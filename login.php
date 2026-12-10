<?php
/* login.php | OWNER: Sara
   Manager login. Checks the username and password against the users table,
   starts a session and sends the manager to manage.php. */

session_start();

// Already logged in: go straight to the manager page
if (isset($_SESSION["username"])) {
    header("location: manage.php");
    exit();
}

$error          = "";
$input_username = "";

// The form was submitted
if (isset($_POST["username"]) && isset($_POST["password"])) {
    require_once "settings.php";
    mysqli_report(MYSQLI_REPORT_OFF);   // do not show database errors to the visitor

    $input_username = trim($_POST["username"]);
    $input_password = $_POST["password"];

    // Do not allow an empty username or password
    if ($input_username == "" || $input_password == "") {
        $error = "Please enter your username and password.";
    } else {
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

        if (!$conn) {
            $error = "Could not connect to the database. Please try again later.";
        } else {
            // Prepared statement: the username is bound as data, so it cannot change the SQL
            $row  = null;
            $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ?");
            if ($stmt) {
                $stmt->bind_param("s", $input_username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result) {
                    $row = $result->fetch_assoc();
                }
                $stmt->close();
            }
            $conn->close();

            // Passwords are stored hashed, so compare with password_verify
            if ($row && password_verify($input_password, $row["password"])) {
                session_regenerate_id(true);            // new session id after login
                $_SESSION["username"] = $row["username"];
                header("location: manage.php");
                exit();
            } else {
                // Same message for a wrong username and a wrong password
                $error = "Incorrect username or password.";
            }
        }
    }
}

// Values read by header.inc
$page_title = "Manager login";
$page_desc  = "Manager login for the Smart-flow recruitment team.";
$current    = "";
$page_css   = "login";     // loads styles/login.css after style.css
include "header.inc";
?>
    <main class="container page-main" id="main-content">
        <section class="content-section login-card" aria-labelledby="login-title">
            <p class="eyebrow">MANAGER AREA</p>
            <h1 id="login-title">Manager login</h1>
            <p>This area is for Smart-flow HR managers. Log in to review job applications.</p>

            <?php if ($error != "") { ?>
                <p class="login-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php } ?>

            <form class="login-form" action="login.php" method="post" novalidate="novalidate">
                <div class="login-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($input_username); ?>">
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>

                <button class="button button-primary" type="submit">Log in</button>
            </form>
        </section>
    </main>
<?php include "footer.inc"; ?>