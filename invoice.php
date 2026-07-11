<?php
require_once "auth_check.php";
$userId = (int)$_SESSION["user_id"];
$bookingId = isset($_GET["booking_id"]) ? (int)$_GET["booking_id"] : 0;

if ($bookingId <= 0) {
    header("Location: booking.php");
    exit;
}

$bookStmt = $conn->prepare(
    "SELECT b.id, b.booking_date, b.time_slot, b.notes, b.total_amount, b.status, b.created_at, u.full_name, u.email, u.phone
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     WHERE b.id = ? AND b.user_id = ?"
);
$bookStmt->bind_param("ii", $bookingId, $userId);
$bookStmt->execute();
$booking = $bookStmt->get_result()->fetch_assoc();
$bookStmt->close();

if (!$booking) {
    header("Location: booking.php");
    exit;
}

$itemsStmt = $conn->prepare(
    "SELECT bi.quantity, bi.unit_price, s.name, s.category
     FROM booking_items bi
     JOIN services s ON s.id = bi.service_id
     WHERE bi.booking_id = ?"
);
$itemsStmt->bind_param("i", $bookingId);
$itemsStmt->execute();
$items = $itemsStmt->get_result();

require_once "includes_header.php";
?>

<section class="invoice-box">
    <div class="invoice-top">
        <div>
            <h1>TMJ Invoice</h1>
            <p>Booking ID: #<?php echo (int)$booking["id"]; ?></p>
            <p>Generated: <?php echo htmlspecialchars($booking["created_at"]); ?></p>
        </div>
        <button type="button" class="btn" onclick="window.print()">Download / Print PDF</button>
    </div>

    <h3>Customer Details</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($booking["full_name"]); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($booking["email"]); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking["phone"] ?? "-"); ?></p>
    <p><strong>Appointment Date:</strong> <?php echo htmlspecialchars($booking["booking_date"]); ?> (<?php echo htmlspecialchars($booking["time_slot"]); ?>)</p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($booking["status"]); ?></p>
    <br>

    <table class="table">
        <thead>
        <tr>
            <th>Service</th>
            <th>Category</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Total</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($it = $items->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($it["name"]); ?></td>
                <td><?php echo htmlspecialchars($it["category"]); ?></td>
                <td><?php echo (int)$it["quantity"]; ?></td>
                <td>₹<?php echo number_format((float)$it["unit_price"], 0); ?></td>
                <td>₹<?php echo number_format((float)$it["unit_price"] * (int)$it["quantity"], 0); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <br>
    <h3>Total Paid: ₹<?php echo number_format((float)$booking["total_amount"], 0); ?></h3>
    <p><strong>Notes:</strong> <?php echo htmlspecialchars($booking["notes"] ?? "-"); ?></p>
    <p>Thank you for choosing TMJ.</p>
</section>

<?php
$itemsStmt->close();
require_once "includes_footer.php";
?>
