<?php
require_once "config.php";
unset($_SESSION["admin_user_id"], $_SESSION["admin_name"], $_SESSION["admin_role"], $_SESSION["admin_profile_image"]);
header("Location: admin_login.php");
exit;
?>
