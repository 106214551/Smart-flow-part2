<?php
/* eoi_actions.php | OWNER: Khadija Boussaha (106237257)
   Two functions that manage.php (Mohammed) calls. Both use prepared statements.

   How manage.php uses them:
       require_once "settings.php";
       require_once "eoi_actions.php";
       $conn = mysqli_connect($host, $user, $pwd, $sql_db);

       $deleted = delete_eoi_by_job($conn, $_POST["jobref"]);
       //   -> number of EOIs deleted (0 = none matched), or -1 if the job reference is invalid

       $ok = update_eoi_status($conn, $_POST["eoi_number"], $_POST["status"]);
       //   -> true if the EOI exists and now has that status, false otherwise

   Works on Rabee's `eoi` table: EOInumber (number), jobref (5 letters/digits),
   status ('New', 'Current' or 'Final').
   This file only defines functions: opening it directly in a browser shows nothing. */

// The only statuses an EOI may have (the eoi table's status column uses the same list).
$EOI_STATUSES = ["New", "Current", "Final"];

/* Delete every EOI for one job reference.
   Returns how many rows were deleted, 0 if none matched,
   or -1 if the job reference is not exactly 5 letters or digits (nothing is deleted). */
function delete_eoi_by_job($conn, $job_ref)
{
    $job_ref = strtoupper(trim((string) $job_ref));

    // Same rule as the apply form: exactly 5 letters or digits.
    if (!preg_match('/^[A-Z0-9]{5}$/', $job_ref)) {
        return -1;
    }

    // Prepared statement: the job reference is sent separately from the SQL,
    // so it can never change the query (prevents SQL injection).
    $stmt = mysqli_prepare($conn, "DELETE FROM eoi WHERE jobref = ?");
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, "s", $job_ref);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return max(0, $deleted);
}

/* Change the status of one EOI.
   Returns true if the EOI exists and now has the new status, false otherwise
   (invalid EOI number, a status outside New/Current/Final, or no such EOI). */
function update_eoi_status($conn, $eoi_number, $status)
{
    global $EOI_STATUSES;

    // EOI numbers are whole numbers from 1 up.
    $eoi_number = filter_var($eoi_number, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($eoi_number === false) {
        return false;
    }

    // Check against the fixed list (exact match), never trust the form value.
    $status = trim((string) $status);
    if (!in_array($status, $EOI_STATUSES, true)) {
        return false;
    }

    // First make sure the EOI exists, so "already had this status" still counts as success.
    $stmt = mysqli_prepare($conn, "SELECT EOInumber FROM eoi WHERE EOInumber = ?");
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "i", $eoi_number);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) === 1;
    mysqli_stmt_close($stmt);

    if (!$exists) {
        return false;
    }

    $stmt = mysqli_prepare($conn, "UPDATE eoi SET status = ? WHERE EOInumber = ?");
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "si", $status, $eoi_number);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
