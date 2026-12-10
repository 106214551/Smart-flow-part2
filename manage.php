<?php
/* manage.php | OWNER: Mohammed
   HR manager page (protected by login).
   My part: list all EOIs, filter by job reference, search by first/last name, choose sort field.
   Delete by job reference and change status are Khadija's (eoi_actions.php).
   All queries use prepared statements. The sort field is checked against a fixed list. */

session_start();

// 1. Login check (Sara's login.php must save this session name)
// TEMPORARY: commented out for testing. REMOVE the /* and */ before you commit.
/*
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
*/

// 2. Database connection
require_once "settings.php";

if (!isset($conn)) {                          // only connect here if settings.php didn't
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
}
if (!$conn) {
    die("Could not connect to the database.");
}

// 3. What the manager typed in the search form
$job   = trim($_GET["job"]   ?? "");
$first = trim($_GET["first"] ?? "");
$last  = trim($_GET["last"]  ?? "");

// 4. Build the query with placeholders (?) so user input never goes into the SQL text
$sql    = "SELECT * FROM eoi WHERE 1=1";
$types  = "";
$params = [];

if ($job !== "") {
    $sql     .= " AND JobReferenceNumber = ?";
    $types   .= "s";
    $params[] = $job;
}
if ($first !== "") {
    $sql     .= " AND FirstName LIKE ?";
    $types   .= "s";
    $params[] = "%" . $first . "%";
}
if ($last !== "") {
    $sql     .= " AND LastName LIKE ?";
    $types   .= "s";
    $params[] = "%" . $last . "%";
}


$allowed = ["EOInumber", "JobReferenceNumber", "FirstName", "LastName", "Status"];
$sort = $_GET["sort"] ?? "EOInumber";
if (!in_array($sort, $allowed, true)) {
    $sort = "EOInumber";
}
$sql .= " ORDER BY " . $sort;

// 6. Run the prepared query
$stmt = mysqli_prepare($conn, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 7. Page settings for header.inc
$page_title = "Manage EOIs";
$page_desc  = "Manage Expressions of Interest for Smart-flow.";
$current    = "";
include 'header.inc';
?>
    <main class="container page-main" id="main-content">
        <section class="content-section" aria-labelledby="manage-title">
            <p class="eyebrow">HR MANAGER</p>
            <h1 id="manage-title">Manage Expressions of Interest</h1>
            <p><a href="logout.php">Log out</a></p>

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
                        <?php foreach ($allowed as $col) { ?>
                            <option value="<?php echo $col; ?>" <?php if ($col === $sort) { echo "selected"; } ?>>
                                <?php echo $col; ?>
                            </option>
                        <?php } ?>
                    </select>
                </p>
                <button class="button button-primary" type="submit">Search</button>
                <a class="button button-quiet" href="manage.php">Show all</a>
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
                                    <td><?php echo htmlspecialchars($row["Status"]); ?></td>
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
include 'footer.inc';
mysqli_close($conn);
?>