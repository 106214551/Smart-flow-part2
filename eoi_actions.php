<?php
/* eoi_actions.php | OWNER: Khadija Boussaha (106237257)
   Two functions that manage.php (Mohammed) calls. Both use prepared statements. */

// The only statuses an EOI may have.
$EOI_STATUSES = ["New", "Current", "Final"];

/* Delete every EOI for one job reference.
   Returns how many rows were deleted, 0 if none matched,
   or -1 if the job reference is invalid. */

function delete_eoi_by_job($conn, $job_ref)
{
    $job_ref = strtoupper(trim((string) $job_ref));

    if (!preg_match('/^[A-Z0-9]{5}$/', $job_ref)) {
        return -1;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM eoi WHERE JobReferenceNumber = ?");

    if (!$stmt) {
        return 0;
    }

    mysqli_stmt_bind_param($stmt, "s", $job_ref);
    mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return max(0, $deleted);
}

/* Change the status of one EOI. */

function update_eoi_status($conn, $eoi_number, $status)
{
    global $EOI_STATUSES;

    $eoi_number = filter_var($eoi_number, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);

    if ($eoi_number === false) {
        return false;
    }

    $status = trim((string) $status);

    if (!in_array($status, $EOI_STATUSES, true)) {
        return false;
    }

    // Check if the EOI exists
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

    // Update the status
    $stmt = mysqli_prepare($conn, "UPDATE eoi SET Status = ? WHERE EOInumber = ?");

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $status, $eoi_number);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $ok;
}
