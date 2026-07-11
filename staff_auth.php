<?php
require_once __DIR__ . "/config.php";

if (!isset($_SESSION["staff_id"]) || (int)$_SESSION["staff_id"] <= 0) {
    header("Location: staff_login.php");
    exit;
}

$staffId = (int)$_SESSION["staff_id"];
$st = $conn->prepare("SELECT is_active FROM staff WHERE id = ? LIMIT 1");
$st->bind_param("i", $staffId);
$st->execute();
$row = $st->get_result()->fetch_assoc();
$st->close();

if (!$row || (int)$row["is_active"] !== 1) {
    unset($_SESSION["staff_id"], $_SESSION["staff_name"], $_SESSION["staff_department"]);
    header("Location: staff_login.php");
    exit;
}
?>

