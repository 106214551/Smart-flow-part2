<?php
/* logout.php | OWNER: Sara
   TODO: end the session (session_start, session_unset, session_destroy)
   and redirect to login.php. */
   <?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;