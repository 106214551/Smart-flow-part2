<?php
// search.php — the job search lives on jobs.php; any request here is forwarded there
// so the site has a single place that renders job listings.
$q = isset($_GET["q"]) ? $_GET["q"] : "";
header("Location: jobs.php?q=" . urlencode($q));
exit;
?>