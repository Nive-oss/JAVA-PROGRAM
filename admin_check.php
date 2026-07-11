<?php
require_once __DIR__ . "/auth_check.php";

if (($_SESSION["role"] ?? "user") !== "admin") {
    header("Location: dashboard.php");
    exit;
}
?>
