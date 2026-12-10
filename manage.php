<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* manage.php | OWNER: Mohammed
   HR manager page (protected by login).
   My part: list all EOIs, filter by job reference, search by first/last name, choose sort field.
   Delete by job reference and change status use Khadija's functions in eoi_actions.php.
   Export EOI records to CSV.
   All queries use prepared statements. 
   used ai to make each part have names to be organised and explain to me how to fix login going blamk! 
   */
   

session_start();

// 1. Login check
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// 2. Database connection
require_once "settings.php";
require_once "eoi_actions.php";

if (!isset($conn)) {
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
}
if (!$conn) {
    die("Could not connect to the database.");
}

// 2b. Handle delete or change status
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = "";
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        if (!isset($_POST["confirm"])) {
            $message = "Tick the box to confirm before deleting.";
        } else {
            $deleted = delete_eoi_by_job($conn, $_POST["jobref"] ?? "");
            if ($deleted === -1) {
                $message = "Enter a valid job reference (5 letters or digits).";
            } else {
                $message = "Deleted " . $deleted . " EOI(s) for that job reference.";
            }
        }
    } elseif ($action === "status") {
        $ok = update_eoi_status($conn, $_POST["eoi_number"] ?? "", $_POST["status"] ?? "");
        $message = $ok ? "Status updated." : "Could not update the status.";
    }

    header("Location: manage.php?msg=" . urlencode($message));
    exit;
}

// 3. Search values
$job = trim($_GET["job"] ?? "");
$first = trim($_GET["first"] ?? "");
$last = trim($_GET["last"] ?? "");

// 4. Build query
$sql = "SELECT * FROM eoi WHERE 1=1";
$types = "";
$params = [];

if ($job !== "") {
    $sql .= " AND JobReferenceNumber = ?";
    $types .= "s";
    $params[] = $job;
}
if ($first !== "") {
    $sql .= " AND FirstName LIKE ?";
    $types .= "s";
    $params[] = "%" . $first . "%";
}
if ($last !== "") {
    $sql .= " AND LastName LIKE ?";
    $types .= "s";
    $params[] = "%" . $last . "%";
}

// 5. Allowed sort fields
$allowed = [
    "EOInumber" => "EOI number",
    "JobReferenceNumber" => "Job reference",
    "FirstName" => "First name",
    "LastName" => "Last name",
    "Status" => "Status"
];

$sort = $_GET["sort"] ?? "EOInumber";
if (!array_key_exists($sort, $allowed)) {
    $sort = "EOInumber";
}
$sql .= " ORDER BY " . $sort;

// 6. Run prepared query
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Query preparation failed: " . htmlspecialchars(mysqli_error($conn)));
}
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 6b. Export EOI records to CSV
if (($_GET["export"] ?? "") === "csv") {
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=eoi_applications.csv");

    $output = fopen("php://output", "w");

    fputcsv($output, [
        "EOI Number",
        "Job Reference",
        "First Name",
        "Last Name",
        "Email",
        "Phone",
        "Skills",
        "Status"
    ]);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row["EOInumber"],
            $row["JobReferenceNumber"],
            $row["FirstName"],
            $row["LastName"],
            $row["Email"],
            $row["Phone"],
            $row["Skills"],
            $row["Status"]
        ]);
    }

    fclose($output);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

// 7. Page settings
$page_title = "Manage EOIs";
$page_desc = "Manage Expressions of Interest for Smart-flow.";
$current = "";
$page_css = "manage";
$msg = $_GET["msg"] ?? "";
include "header.inc";
?>

<main class="container page-main" id="main-content">
    <section class="content-section" aria-labelledby="manage-title">
        <p class="eyebrow">HR MANAGER</p>
        <h1 id="manage-title">Manage Expressions of Interest</h1>
        <p><a href="logout.php">Log out</a></p>

        <?php if ($msg !== "") { ?>
            <p role="status"><strong><?php echo htmlspecialchars($msg); ?></strong></p>
        <?php } ?>

        <!-- Search and sort form -->
        <form method="get" action="manage.php" novalidate>
            <p>
                <label for="job">Job reference</label>
                <input type="text" id="job" name="job" value="<?php echo htmlspecialchars($job); ?>">
            </p>
            <p>
                <label for="first">First name</label>
                <input type="text" id="first" name="first" value="<?php echo htmlspecialchars($first); ?>">
            </p>
            <p>
                <label for="last">Last name</label>
                <input type="text" id="last" name="last" value="<?php echo htmlspecialchars($last); ?>">
            </p>
            <p>
                <label for="sort">Sort by</label>
                <select id="sort" name="sort">
                    <?php foreach ($allowed as $col => $label) { ?>
                        <option value="<?php echo $col; ?>" <?php if ($col === $sort) echo "selected"; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php } ?>
                </select>
            </p>
            <button class="button button-primary" type="submit">Search</button>

            <button class="button button-primary" type="submit" name="export" value="csv">
                Export CSV
            </button>

            <a class="button button-quiet" href="manage.php">Show all</a>
        </form>

        <!-- Delete applications by job reference -->
        <h2>Delete applications by job reference</h2>
        <form method="post" action="manage.php" novalidate>
            <input type="hidden" name="action" value="delete">
            <p>
                <label for="del-job">Job reference</label>
                <input type="text" id="del-job" name="jobref">
            </p>
            <p>
                <input type="checkbox" id="del-confirm" name="confirm" value="yes">
                <label for="del-confirm">Yes, delete all applications for this job reference</label>
            </p>
            <button class="button button-primary" type="submit">Delete</button>
        </form>

        <h2>Results</h2>
        <?php if (!$result || mysqli_num_rows($result) === 0) { ?>
            <p>No EOIs found.</p>
        <?php } else { ?>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="List of EOIs">
                <table>
                    <caption>Expressions of Interest</caption>
                    <thead>
                        <tr>
                            <th scope="col">EOI #</th>
                            <th scope="col">Job ref</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Skills</th>
                            <th scope="col">Status</th>
                            <th scope="col">Change status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <th scope="row"><?php echo (int)$row["EOInumber"]; ?></th>
                                <td><?php echo htmlspecialchars($row["JobReferenceNumber"]); ?></td>
                                <td><?php echo htmlspecialchars($row["FirstName"] . " " . $row["LastName"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Email"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Phone"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Skills"] ?? ""); ?></td>
                                <td>
                                    <span class="status status-<?php echo htmlspecialchars(strtolower($row["Status"])); ?>">
                                        <?php echo htmlspecialchars($row["Status"]); ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Change this EOI's status -->
                                    <form method="post" action="manage.php" novalidate>
                                        <input type="hidden" name="action" value="status">
                                        <input type="hidden" name="eoi_number" value="<?php echo (int)$row["EOInumber"]; ?>">

                                        <select name="status" style="cursor: pointer;" aria-label="New status for EOI <?php echo (int)$row["EOInumber"]; ?>">
                                            <option value="New" <?php if ($row["Status"] === "New") echo "selected"; ?>>New</option>
                                            <option value="Current" <?php if ($row["Status"] === "Current") echo "selected"; ?>>Current</option>
                                            <option value="Final" <?php if ($row["Status"] === "Final") echo "selected"; ?>>Final</option>
                                        </select>

                                        <button class="button button-primary" type="submit">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </section>
</main>

<?php
mysqli_stmt_close($stmt);
include "footer.inc";
mysqli_close($conn);
?>
