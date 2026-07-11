<?php
require_once "auth_check.php";

$serviceId = isset($_GET["service_id"]) ? (int)$_GET["service_id"] : 0;
$userId = (int)$_SESSION["user_id"];

if ($serviceId > 0) {
    $find = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND service_id = ?");
    $find->bind_param("ii", $userId, $serviceId);
    $find->execute();
    $res = $find->get_result();

    if ($res->num_rows === 1) {
        $existing = $res->fetch_assoc();
        $newQty = (int)$existing["quantity"] + 1;
        $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $newQty, $existing["id"]);
        $update->execute();
        $update->close();
    } else {
        $insert = $conn->prepare("INSERT INTO cart_items (user_id, service_id, quantity) VALUES (?, ?, 1)");
        $insert->bind_param("ii", $userId, $serviceId);
        $insert->execute();
        $insert->close();
    }
    $find->close();
}

header("Location: cart.php");
exit;
?>
