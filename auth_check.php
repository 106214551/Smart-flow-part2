<?php
/* auth_check.php | OWNER: Sara
   Keeps a page for logged-in managers only.

   HOW TO USE (Mohammed): put this on the VERY FIRST line of manage.php,
   before any HTML and before header.inc:

       <?php
       require_once "auth_check.php";

   Anyone who is not logged in is sent to login.php.
   $_SESSION["username"] holds the manager's name. Add a link to logout.php on the page. */

session_start();

if (!isset($_SESSION["username"])) {
    header("location: login.php");
    exit();
}