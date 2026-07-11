<?php
require_once "auth_check.php";
$userId = (int)$_SESSION["user_id"];
$msg = "";
$msgClass = "";

$sumStmt = $conn->prepare(
    "SELECT COALESCE(SUM(c.quantity * s.price), 0) AS total
     FROM cart_items c
     JOIN services s ON s.id = c.service_id
     WHERE c.user_id = ?"
);
$sumStmt->bind_param("i", $userId);
$sumStmt->execute();
$total = (float)$sumStmt->get_result()->fetch_assoc()["total"];
$sumStmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingDate = $_POST["booking_date"] ?? "";
    $timeSlot = $_POST["time_slot"] ?? "Morning";
    $notes = trim($_POST["notes"] ?? "");

    if ($total <= 0) {
        $msg = "Cart is empty. Add services before booking.";
        $msgClass = "error";
    } elseif ($bookingDate === "") {
        $msg = "Please choose date and time slot.";
        $msgClass = "error";
    } else {
        $cartRowsStmt = $conn->prepare(
            "SELECT service_id, quantity, s.price
             FROM cart_items c
             JOIN services s ON s.id = c.service_id
             WHERE c.user_id = ?"
        );
        $cartRowsStmt->bind_param("i", $userId);
        $cartRowsStmt->execute();
$res = $cartRowsStmt->get_result();
$cartRows = [];
while ($row = $res->fetch_assoc()) {
    $cartRows[] = $row;
}
$cartRowsStmt->close();

        $book = $conn->prepare(
            "INSERT INTO bookings (user_id, booking_date, time_slot, notes, total_amount, status)
             VALUES (?, ?, ?, ?, ?, 'Pending')"
        );
        $book->bind_param("isssd", $userId, $bookingDate, $timeSlot, $notes, $total);
        if ($book->execute()) {
            $bookingId = (int)$conn->insert_id;
            if (!empty($cartRows)) {
                $itemIns = $conn->prepare(
                    "INSERT INTO booking_items (booking_id, service_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
                );
                foreach ($cartRows as $item) {
                    $serviceId = (int)$item["service_id"];
                    $qty = (int)$item["quantity"];
                    $price = (float)$item["price"];
                    $itemIns->bind_param("iiid", $bookingId, $serviceId, $qty, $price);
                    $itemIns->execute();
                }
                $itemIns->close();
            }
            $clear = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
            $clear->bind_param("i", $userId);
            $clear->execute();
            $clear->close();
            $msg = "Booking confirmed successfully!";
            $msgClass = "success";
        } else {
            $msg = "Booking failed. Try again.";
            $msgClass = "error";
        }
        $book->close();
    }
}

$history = $conn->prepare(
    "SELECT id, booking_date, time_slot, total_amount, status, created_at
     FROM bookings WHERE user_id = ? ORDER BY id DESC"
);
$history->bind_param("i", $userId);
$history->execute();
$bookings = $history->get_result();

require_once "includes_header.php";
?>

<section class="hero">
    <h1>Book a Service</h1>
    <p>Select your preferred date and slot for your cart services.</p>
</section>

<section class="form-card">
    <?php if ($msg !== ""): ?>
        <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($total <= 0): ?>
        <div style="text-align: center; padding: 20px;">
            <h3>Your cart is empty</h3>
            <p>Please <a href="services.php" style="color: var(--primary); font-weight: 600;">select some services</a> before proceeding to booking.</p>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="row">
                <div>
                    <label>Booking Date</label>
                    <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div>
                    <label>Time Slot</label>
                    <select name="time_slot">
                        <option>Morning</option>
                        <option>Afternoon</option>
                        <option>Evening</option>
                    </select>
                </div>
            </div>
            <label>Special Notes</label>
            <textarea name="notes" rows="4" placeholder="Write preferred style, color, event details..."></textarea>
            <button type="submit">Confirm Booking</button>
        </form>
    <?php endif; ?>
</section>

<h3>Your Booking History</h3>
<table class="table">
    <thead>
    <tr>
        <th>Date</th>
        <th>Slot</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Created</th>
        <th>Invoice</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($b = $bookings->fetch_assoc()): ?>
        <tr>
                <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($b["time_slot"]); ?></td>
                <td>₹<?php echo number_format((float)$b["total_amount"], 0); ?></td>
                <td><?php echo htmlspecialchars($b["status"]); ?></td>
                <td><?php echo htmlspecialchars($b["created_at"]); ?></td>
                <td><a class="btn btn-secondary" href="invoice.php?booking_id=<?php echo (int)$b["id"]; ?>">Invoice PDF</a></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$history->close();
require_once "includes_footer.php";
?>
