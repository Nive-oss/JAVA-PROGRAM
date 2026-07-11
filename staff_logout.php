<?php
require_once "config.php";
unset($_SESSION["staff_id"], $_SESSION["staff_name"], $_SESSION["staff_department"]);
header("Location: staff_login.php");
exit;
?>

