<?php
/* process_eoi.php
   Author: Rabee | Group G02 | COS10026 Web Technology Project, Part 2
   Created: 2026 | Purpose: job application form (EOI) for Smart-flow */
require_once "settings.php";
session_start();

$always_sent = ["jobref", "firstname", "lastname", "DOB", "street", "suburb", "postcode", "email", "phone", "otherskills"];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit();
}

foreach ($always_sent as $field) {
  if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
    header("Location: apply.php");
    exit();
  }
}

function clean($value) {
  return stripslashes(trim($value));
}

$jobref = clean($_POST["jobref"]);
$firstname = clean($_POST["firstname"]);
$lastname = clean($_POST["lastname"]);
$dob = clean($_POST["DOB"]);
$street = clean($_POST["street"]);
$suburb = clean($_POST["suburb"]);
$postcode = clean($_POST["postcode"]);
$email = clean($_POST["email"]);
$phone = clean($_POST["phone"]);
$otherskills = clean($_POST["otherskills"]);

$gender = (isset($_POST["gender"]) && is_string($_POST["gender"])) ? clean($_POST["gender"]) : "";
$state  = (isset($_POST["state"])  && is_string($_POST["state"]))  ? clean($_POST["state"])  : "";

$skills = [];
if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
  foreach ($_POST["skills"] as $skill) {
    if (is_string($skill)) {
      $skills[] = clean($skill);
    }
  }
}

$errors =[];

$allowed_states = ["NSW", "VIC", "QLD", "WA", "SA", "TAS", "ACT", "NT"];
$allowed_genders = ["male", "female"];
$allowed_skills  = ["Git & Version Control", "Figma/Design Tools",
                    "Data Visualisation", "Web Development",
                    "Transport Planning", "Energy Systems",
                    "Stakeholder Engagement", "Web Accessibility (WCAG)"];

if (!preg_match('/^[a-zA-Z0-9]{5}$/', $jobref)) {
  $errors["jobref"] = "Job reference must be exactly 5 letters or digits.";
}
if (!preg_match('/^[a-zA-Z]{1,20}$/', $firstname)) {
  $errors["firstname"] = "First name must be 1 to 20 letters only.";
}
if (!preg_match('/^[a-zA-Z]{1,20}$/', $lastname)) {
  $errors["lastname"] = "Last name must be 1 to 20 letters only.";
}

$dob_sql = "";                                    

if (!preg_match('#^(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}$#D', $dob)) {
  $errors["DOB"] = "Enter your date of birth as dd/mm/yyyy.";
} else {
  [$day, $month, $year] = array_map("intval", explode("/", $dob)); 
  if (!checkdate($month, $day, $year)) {         
    $errors["DOB"] = "That date does not exist.";
  } else {
    $dob_sql = sprintf("%04d-%02d-%02d", $year, $month, $day);
    if ($dob_sql > date("Y-m-d")) {
      $errors["DOB"] = "Date of birth cannot be in the future.";
    }
  }
}

if (!in_array($gender, $allowed_genders, true)) {
  $errors["gender"] = "Select a valid gender.";
}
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
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
  $errors["email"] = "Enter a valid email address (max 100 characters).";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
  $errors["phone"] = "Phone number must be 8 to 12 digits.";
}
foreach ($skills as $skill) {
  if (!in_array($skill, $allowed_skills, true)) {
    $errors["skills"] = "One or more of the selected skills is not valid.";
  }
}
if (mb_strlen($otherskills) > 1000) {
  $errors["otherskills"] = "Other skills must be 1000 characters or less.";
}

if (!empty($errors)) {
    $_SESSION["eoi_errors"] = $errors;
    $_SESSION["eoi_old"] = [
      "jobref" => $jobref, "firstname" => $firstname, "lastname" => $lastname,
      "DOB" => $dob, "gender" => $gender, "street" => $street, "suburb" => $suburb,
      "state" => $state, "postcode" => $postcode, "email" => $email, "phone" => $phone,
      "skills" => $skills, "otherskills" => $otherskills
    ];
    header("Location: apply.php");
    exit();
  }

mysqli_report(MYSQLI_REPORT_OFF);

function esc($value) {
  return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$page_title = "Application Result";
$page_desc  = "Result of your Smart-flow job application.";
$current    = "apply";
include "header.inc";
?>
<main class="container page-main" id="main-content">
  <section class="content-section">
<?php

$jobref = esc($jobref);       $firstname = esc($firstname);
$lastname = esc($lastname);   $street = esc($street);
$suburb = esc($suburb);       $postcode = esc($postcode);
$email = esc($email);         $phone = esc($phone);
$otherskills = esc($otherskills);
$skills_str = esc(implode(", ", array_unique($skills)));

$eoi_number = null;
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if ($conn) {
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

  if (mysqli_query($conn, $create)) {
    $insert = "INSERT INTO eoi (jobref, firstname, lastname, DOB, gender, street,
                suburb, state, postcode, email, phone, skills, otherskills)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $insert);
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "sssssssssssss", $jobref, $firstname,
        $lastname, $dob_sql, $gender, $street, $suburb, $state, $postcode,
        $email, $phone, $skills_str, $otherskills);
      if (mysqli_stmt_execute($stmt)) {
        $eoi_number = mysqli_insert_id($conn);
      }
      mysqli_stmt_close($stmt);
    }
  }
  mysqli_close($conn);
}

  if ($eoi_number) {
    echo "<h1>Application received</h1>";
    echo "<p>Thank you, " . $firstname . ". Your EOI number is <strong>" . $eoi_number . "</strong>.</p>";
    echo "<p>Please keep this number for your records.</p>";
  } else {
    echo "<h1>Something went wrong</h1>";
    echo '<p>We could not save your application. Please try again later.</p>';
    echo '<p><a class="button button-primary" href="apply.php">Back to the form</a></p>';
  }
?>
</section>
</main>
<?php include "footer.inc"; ?>