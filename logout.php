<?php
/* logout.php | OWNER: Sara
   Ends the session and goes back to the login page. */

session_start();
session_unset();
session_destroy();
header("location: login.php");
exit();
