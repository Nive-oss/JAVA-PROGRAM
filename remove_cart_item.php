<?php
require_once "auth_check.php";

$cartId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$userId = (int)$_SESSION["user_id"];

if ($cartId > 0) {
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cartId, $userId);
    $stmt->execute();
    $stmt->close();
}

header("Location: cart.php");
exit;
?>
