<?php
/**
 * process_eoi.php
 * Project:    Smart-flow, COS10026 Applied Web Project Part 2 (Group G02)
 * Author:     Rabee
 * Created:    December 2026
 * Purpose:    Receives the job application form (apply.php) by POST, validates and
 *             sanitises every field on the server, stores the Expression of Interest
 *             in the `eoi` table and shows the generated EOInumber.
 * Pattern:    Post/Redirect/Get. A POST never prints a page: it validates, inserts and
 *             redirects. The confirmation is shown by the following GET, so refreshing
 *             the page cannot submit the application twice.
 * Depends on: settings.php (database settings), header.inc, footer.inc
 * Security:   direct-access guard, allow-list validation, prepared statements,
 *             HTML escaping, no database errors shown to visitors.
 */

require_once "settings.php";  // $host, $user, $pwd, $sql_db (stops the script if missing)
session_start();  // carries errors, input and the result between requests

// Without this, PHP throws an uncaught exception on a database failure and prints a
// stack trace with file paths. OFF makes mysqli return false so we can show a generic message.
mysqli_report(MYSQLI_REPORT_OFF);

/* ---------- 1. Helper functions ---------- */

/** Trim whitespace and remove backslashes from one submitted value. */
function clean($value) {
  return stripslashes(trim($value));
}

/** Escape a value for safe output in HTML and for storage (<, >, &, " and ' become codes). */
function esc($value) {
  return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

/* ---------- 2. Result page: the GET that follows a successful or failed save ---------- */

// After a POST has been processed, the browser is redirected back to this file with a GET.
// If the session holds a result, show it once and stop. Visits without a result fall
// through to the guard below and are sent to the form.
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_SESSION["eoi_result"])) {
  $result = $_SESSION["eoi_result"];
  unset($_SESSION["eoi_result"]);   // show once: a refresh must not show it again

   // Variables read by header.inc
  $page_title = "Application Result";
  $page_desc  = "Result of your Smart-flow job application.";
  $current    = "apply";
  include "header.inc";

  echo '<main class="container page-main" id="main-content"><section class="content-section">';
  if ($result["number"]) {
    echo "<h1>Application received</h1>";
    // The name was validated as letters only and is escaped again on output; the number is
    // cast to int so only digits can be printed.
    echo "<p>Thank you, " . esc($result["firstname"]) . ". Your EOI number is <strong>" . (int)$result["number"] . "</strong>.</p>";
    echo "<p>Please keep this number for your records.</p>";
  } else {
    // Any failure (connection, table, prepare, execute) ends here with one generic message,
    // so database details are never exposed to the visitor.
    echo "<h1>Something went wrong</h1>";
    echo '<p>We could not save your application. Please try again later.</p>';
    echo '<p><a class="button button-primary" href="apply.php">Back to the form</a></p>';
  }
  echo '</section></main>';

  include "footer.inc";   // also closes </body> and </html>
  exit();
}

/* ---------- 3. Guard: accept only a real form submission ---------- */

// Fields a browser ALWAYS sends, even when empty. Radios, checkboxes and the disabled
// "Select a state" option are not sent when nothing is chosen, so they are left out
// here and handled by validation instead (a missing one then gives a clear error
// message instead of a silent redirect).
$always_sent = ["jobref", "firstname", "lastname", "DOB", "street", "suburb", "postcode", "email", "phone", "otherskills"];

// Typing the URL, a bookmark or a link is a GET request, not a POST: send them to the form.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: apply.php");
  exit(); // header() only queues the redirect; exit() stops the rest of the script
}

// A hand-built POST may omit fields or send arrays (firstname[]=x), which would crash trim(), so it is not used here.
foreach ($always_sent as $field) {
  if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
    header("Location: apply.php");
    exit();
  }
}

/* ---------- 4. Read and clean the submitted values ---------- */

// Values are kept raw here (not HTML-escaped) so validation sees what the user typed.
$jobref = clean($_POST["jobref"]);
$firstname = clean($_POST["firstname"]);
$lastname = clean($_POST["lastname"]);
$dob = clean($_POST["DOB"]);  // as typed, dd/mm/yyyy; converted to $dob_sql below
$street = clean($_POST["street"]);
$suburb = clean($_POST["suburb"]);
$postcode = clean($_POST["postcode"]);
$email = clean($_POST["email"]);
$phone = clean($_POST["phone"]);
$otherskills = clean($_POST["otherskills"]);

// Possibly missing fields: use "" when absent or not text so validation reports them.
$gender = (isset($_POST["gender"]) && is_string($_POST["gender"])) ? clean($_POST["gender"]) : "";
$state  = (isset($_POST["state"])  && is_string($_POST["state"]))  ? clean($_POST["state"])  : "";

// Skills arrive as an array (name="skills[]"). Keep only text items.
$skills = [];
if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
  foreach ($_POST["skills"] as $skill) {
    if (is_string($skill)) {
      $skills[] = clean($skill);
    }
  }
}

/* ---------- 5. Validate (collect every error, do not stop at the first) ---------- */

$errors = []; // field name => message

// Opened here because the job reference check needs the database. The same connection
// is reused when the application is stored (section 7).
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

// Allow-lists: only values offered by the form are accepted. They must match the
// value="" attributes in apply.php exactly.
$allowed_states = ["NSW", "VIC", "QLD", "WA", "SA", "TAS", "ACT", "NT"];
$allowed_genders = ["male", "female"];
$allowed_skills  = ["Git & Version Control", "Figma/Design Tools",
                    "Data Visualisation", "Web Development",
                    "Transport Planning", "Energy Systems",
                    "Stakeholder Engagement", "Web Accessibility (WCAG)"];

// Format rules. ^ and $ anchor each pattern so the WHOLE value must match.
if (!preg_match('/^[a-zA-Z0-9]{5}$/', $jobref)) {
  $errors["jobref"] = "Job reference must be exactly 5 letters or digits.";
} else {
  // The format is fine, now check that a job with this reference really exists (helps with data integrity)
  $job_exists = false;
  if ($conn) {
    $q = mysqli_prepare($conn, "SELECT 1 FROM jobs WHERE job_ref = ? LIMIT 1");
    if ($q) {
      mysqli_stmt_bind_param($q, "s", $jobref);   // bound separately: no SQL injection
      mysqli_stmt_execute($q);
      mysqli_stmt_store_result($q);               // lets us count the rows found
      $job_exists = mysqli_stmt_num_rows($q) > 0;
      mysqli_stmt_close($q);
    }
    if (!$job_exists) {
      $errors["jobref"] = "No job found with that reference. Please check the Jobs page.";
    }
  }
}
if (!preg_match('/^[a-zA-Z]{1,20}$/', $firstname)) {
  $errors["firstname"] = "First name must be 1 to 20 letters only.";
}
if (!preg_match('/^[a-zA-Z]{1,20}$/', $lastname)) {
  $errors["lastname"] = "Last name must be 1 to 20 letters only.";
}

// Date of birth: the user types dd/mm/yyyy (Part 1 feedback) but MySQL DATE needs
// yyyy-mm-dd, so check the format, check the date exists, then convert.
$dob_sql = "";   // the yyyy-mm-dd version used for the database insert

// '#' is the regex delimiter because the pattern itself contains slashes.
if (!preg_match('#^(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}$#D', $dob)) {
  $errors["DOB"] = "Enter your date of birth as dd/mm/yyyy.";
} else {
  [$day, $month, $year] = array_map("intval", explode("/", $dob));
  // The regex checks the shape only; checkdate() knows month lengths and leap years.
  if (!checkdate($month, $day, $year)) {
    $errors["DOB"] = "That date does not exist.";
  } else {
    $dob_sql = sprintf("%04d-%02d-%02d", $year, $month, $day);
    // Both strings are zero-padded yyyy-mm-dd, so a text comparison orders dates correctly.
    if ($dob_sql > date("Y-m-d")) {
      $errors["DOB"] = "Date of birth cannot be in the future.";
    }
  }
}

// Strict comparison (third argument true) so PHP's loose typing cannot let a forged value through.
if (!in_array($gender, $allowed_genders, true)) {
  $errors["gender"] = "Select a valid gender.";
}
// mb_strlen counts characters the way MySQL does (strlen would count bytes).
if ($street === "" || mb_strlen($street) > 40) {
  $errors["street"] = "Street address is required (max 40 characters).";
}
if ($suburb === "" || mb_strlen($suburb) > 40) {
  $errors["suburb"] = "Suburb is required (max 40 characters).";
}
if (!in_array($state, $allowed_states, true)) {
  $errors["state"] = "Select a valid state.";
}
if (!preg_match('/^[0-9]{4}$/', $postcode)) {
  $errors["postcode"] = "Postcode must be exactly 4 digits.";
}
// filter_var is PHP's built-in email check, more reliable than a hand-written regex.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
  $errors["email"] = "Enter a valid email address (max 100 characters).";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
  $errors["phone"] = "Phone number must be 8 to 12 digits.";
}
// Every ticked skill must be on the allow-list (a forged request could send anything).
foreach ($skills as $skill) {
  if (!in_array($skill, $allowed_skills, true)) {
    $errors["skills"] = "One or more of the selected skills is not valid.";
  }
}
if (mb_strlen($otherskills) > 1000) {
  $errors["otherskills"] = "Other skills must be 1000 characters or less.";
}

/* ---------- 6. On errors: save input in the session and return to the form ---------- */

// Nothing is stored when validation fails. The raw input and the messages are left in
// the session; apply.php shows them, refills the form, then deletes them.
if (!empty($errors)) {
    $_SESSION["eoi_errors"] = $errors;
    $_SESSION["eoi_old"] = [
      "jobref" => $jobref, "firstname" => $firstname, "lastname" => $lastname,
      "DOB" => $dob, "gender" => $gender, "street" => $street, "suburb" => $suburb,
      "state" => $state, "postcode" => $postcode, "email" => $email, "phone" => $phone,
      "skills" => $skills, "otherskills" => $otherskills
    ];
    header("Location: apply.php"); // Post/Redirect/Get: refreshing the form reloads a GET
    exit(); // never reach the insert with invalid data
}

/* ---------- 7. Store the EOI (prepared statement). Prints nothing. ---------- */

// Escape AFTER validating: escaping first would turn "&" into "&amp;" and break the
// skills allow-list check. gender, state and dob are not escaped because they already
// passed strict allow-list or format checks and cannot contain special characters.
$jobref = esc($jobref);       $firstname = esc($firstname);
$lastname = esc($lastname);   $street = esc($street);
$suburb = esc($suburb);       $postcode = esc($postcode);
$email = esc($email);         $phone = esc($phone);
$otherskills = esc($otherskills);

// Remove duplicate ticks (a forged request could repeat one skill many times), then
// join into one comma-separated string for the single `skills` column.
$skills_str = esc(implode(", ", array_unique($skills)));

$eoi_number = null; // stays null unless the insert succeeds; the result below depends on it

if ($conn) {
  // The table is created in code if it does not exist yet (assessment requirement).
  //  - EOInumber: MySQL numbers each row automatically
  //  - postcode and phone are text, not numbers, so leading zeros (0800, 0412...) are kept
  //  - street, suburb and email are 255 wide because escaping makes text longer
  //    (' becomes &#039;), so a valid 40-character street can exceed 40 once stored
  //  - ENUM columns let the database itself refuse values outside the list
  //  - status starts as 'New' (HR manager changes it in manage.php)
  $create = "CREATE TABLE IF NOT EXISTS eoi (
    EOInumber INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jobref CHAR(5) NOT NULL,
    firstname VARCHAR(20) NOT NULL,
    lastname VARCHAR(20) NOT NULL,
    DOB DATE NOT NULL,
    gender ENUM('male','female') NOT NULL,
    street VARCHAR(255) NOT NULL,
    suburb VARCHAR(255) NOT NULL,
    state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
    postcode CHAR(4) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    skills VARCHAR(255) NOT NULL DEFAULT '',
    otherskills TEXT,
    status ENUM('New','Current','Final') NOT NULL DEFAULT 'New'
  )";

  // Each step runs only if the previous one succeeded.
  if (mysqli_query($conn, $create)) {
    // Prepared statement: the SQL structure (with ? placeholders) is sent first and the
    // values are bound separately, so user input can never be interpreted as SQL
    // (prevents SQL injection). EOInumber and status are filled in by MySQL.
    $insert = "INSERT INTO eoi (jobref, firstname, lastname, DOB, gender, street,
                suburb, state, postcode, email, phone, skills, otherskills)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $insert);
    if ($stmt) {
      // One "s" (string) per placeholder; the order must match the column order above.
      mysqli_stmt_bind_param($stmt, "sssssssssssss", $jobref, $firstname,
        $lastname, $dob_sql, $gender, $street, $suburb, $state, $postcode,
        $email, $phone, $skills_str, $otherskills);
      if (mysqli_stmt_execute($stmt)) {
        $eoi_number = mysqli_insert_id($conn);  // the number MySQL just generated
      }
      mysqli_stmt_close($stmt);
    }
  }
  mysqli_close($conn);
}

/* ---------- 8. Post/Redirect/Get: record the outcome and redirect ---------- */

// Success and failure both go through the session, so this POST never prints a page.
// Section 2 shows the result on the GET that follows. number is null when anything failed.
$_SESSION["eoi_result"] = ["number" => $eoi_number, "firstname" => $firstname];
header("Location: process_eoi.php");
exit();