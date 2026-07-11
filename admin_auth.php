<?php
require_once __DIR__ . "/config.php";

if (!isset($_SESSION["admin_user_id"]) || ($_SESSION["admin_role"] ?? "") !== "admin") {
    header("Location: admin_login.php");
    exit;
}
?>
