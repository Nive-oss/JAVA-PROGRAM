<?php
require_once "admin_header.php";
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingId = (int)($_POST["booking_id"] ?? 0);
    $status = $_POST["status"] ?? "Pending";
    $staffId = (int)($_POST["staff_id"] ?? 0);
    $allowed = ["Pending", "Confirmed", "Completed", "Cancelled"];
    if ($bookingId > 0 && in_array($status, $allowed, true)) {
        $staffIdOrNull = $staffId > 0 ? $staffId : null;
        $st = $conn->prepare("UPDATE bookings SET status=?, staff_id=? WHERE id=?");
        $st->bind_param("sii", $status, $staffIdOrNull, $bookingId);
        $st->execute();
        $st->close();
        $msg = "Booking updated (status/assignment).";
        $msgClass = "success";
    }
}

$bookings = $conn->query(
    "SELECT b.id, u.full_name, u.email, b.booking_date, b.time_slot, b.total_amount, b.status, b.created_at,
            b.staff_id, s.full_name AS staff_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     LEFT JOIN staff s ON s.id = b.staff_id
     ORDER BY b.id DESC"
);

$staffList = $conn->query("SELECT id, full_name, department, is_active FROM staff WHERE is_active = 1 ORDER BY department, full_name");
$staffOptions = [];
if ($staffList) {
    while ($s = $staffList->fetch_assoc()) {
        $staffOptions[] = $s;
    }
}
?>

<h2>Manage Bookings</h2>
<?php if ($msg !== ""): ?><div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<table class="table">
    <thead>
    <tr><th>ID</th><th>User</th><th>Email</th><th>Date</th><th>Slot</th><th>Amount</th><th>Assigned Staff</th><th>Status</th><th>Created</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php while ($b = $bookings->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo (int)$b["id"]; ?></td>
            <td><?php echo htmlspecialchars($b["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($b["email"]); ?></td>
            <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
            <td><?php echo htmlspecialchars($b["time_slot"]); ?></td>
            <td>₹<?php echo number_format((float)$b["total_amount"], 0); ?></td>
            <td><?php echo htmlspecialchars($b["staff_name"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($b["status"]); ?></td>
            <td><?php echo htmlspecialchars($b["created_at"]); ?></td>
            <td>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="booking_id" value="<?php echo (int)$b["id"]; ?>">
                    <select name="staff_id">
                        <option value="0">Unassigned</option>
                        <?php foreach ($staffOptions as $s): ?>
                            <?php
                            $label = $s["full_name"] . " (" . $s["department"] . ")";
                            $selected = ((int)$b["staff_id"] === (int)$s["id"]) ? "selected" : "";
                            ?>
                            <option value="<?php echo (int)$s["id"]; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="status">
                        <option <?php echo $b["status"] === "Pending" ? "selected" : ""; ?>>Pending</option>
                        <option <?php echo $b["status"] === "Confirmed" ? "selected" : ""; ?>>Confirmed</option>
                        <option <?php echo $b["status"] === "Completed" ? "selected" : ""; ?>>Completed</option>
                        <option <?php echo $b["status"] === "Cancelled" ? "selected" : ""; ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>
