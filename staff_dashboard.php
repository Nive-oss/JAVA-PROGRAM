<?php
require_once "staff_header.php";

$staffId = (int)$_SESSION["staff_id"];
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "update_status") {
        $bookingId = (int)($_POST["booking_id"] ?? 0);
        $status = $_POST["status"] ?? "Pending";
        $allowed = ["Pending", "Confirmed", "Completed", "Cancelled"];
        if ($bookingId > 0 && in_array($status, $allowed, true)) {
            $st = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND staff_id = ?");
            $st->bind_param("sii", $status, $bookingId, $staffId);
            $st->execute();
            $st->close();
            $msg = "Booking status updated.";
            $msgClass = "success";
        } else {
            $msg = "Invalid status update.";
            $msgClass = "error";
        }
    } elseif ($action === "request_leave") {
        $leaveType = $_POST["leave_type"] ?? "Casual";
        $startDate = $_POST["start_date"] ?? "";
        $endDate = $_POST["end_date"] ?? "";
        $reason = trim($_POST["reason"] ?? "");

        $allowedTypes = ["Casual", "Sick", "Emergency", "Other"];
        if ($startDate !== "" && $endDate !== "" && in_array($leaveType, $allowedTypes, true) && $startDate <= $endDate) {
            $st = $conn->prepare(
                "INSERT INTO staff_leave_requests (staff_id, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?)"
            );
            $st->bind_param("issss", $staffId, $leaveType, $startDate, $endDate, $reason);
            $st->execute();
            $st->close();
            $msg = "Leave request submitted.";
            $msgClass = "success";
        } else {
            $msg = "Please select valid leave dates and type.";
            $msgClass = "error";
        }
    } elseif ($action === "update_profile") {
        $name = trim($_POST["full_name"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        if ($name !== "") {
            $st = $conn->prepare("UPDATE staff SET full_name = ?, phone = ? WHERE id = ?");
            $st->bind_param("ssi", $name, $phone, $staffId);
            $st->execute();
            $_SESSION["staff_name"] = $name;
            $st->close();
            $msg = "Profile updated.";
            $msgClass = "success";
        }
    }
}

$staffData = $conn->query("SELECT full_name, email, phone, department FROM staff WHERE id = $staffId")->fetch_assoc();

$leaveStmt = $conn->prepare(
    "SELECT id, leave_type, start_date, end_date, status, admin_note, created_at
     FROM staff_leave_requests
     WHERE staff_id = ?
     ORDER BY id DESC"
);
$leaveStmt->bind_param("i", $staffId);
$leaveStmt->execute();
$leaveRows = $leaveStmt->get_result();

$stmt = $conn->prepare(
    "SELECT b.id, u.full_name, u.email, u.phone, b.booking_date, b.time_slot, b.total_amount, b.status, b.created_at
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     WHERE b.staff_id = ?
     ORDER BY b.id DESC"
);
$stmt->bind_param("i", $staffId);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<section class="hero admin-hero">
    <h1>My Assigned Bookings</h1>
    <p>Update the booking status after service confirmation/completion.</p>
</section>

<?php if ($msg !== ""): ?>
    <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<div class="row" style="align-items: flex-start;">
    <section class="form-card admin-form-card" style="margin: 0;">
        <h3>My Profile</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update_profile">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($staffData["full_name"]); ?>" required>
            <label>Email (Read-only)</label>
            <input type="email" value="<?php echo htmlspecialchars($staffData["email"]); ?>" disabled>
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($staffData["phone"]); ?>">
            <label>Department (Read-only)</label>
            <input type="text" value="<?php echo htmlspecialchars($staffData["department"]); ?>" disabled>
            <button type="submit">Update Profile</button>
        </form>
    </section>

    <section class="form-card admin-form-card" style="margin: 0;">
        <h3>Request Leave</h3>
        <form method="POST">
            <input type="hidden" name="action" value="request_leave">
            <div class="row">
                <div>
                    <label>Leave Type</label>
                    <select name="leave_type">
                        <option>Casual</option>
                        <option>Sick</option>
                        <option>Emergency</option>
                        <option>Other</option>
                    </select>
                </div>
                <div></div>
            </div>
            <div class="row">
                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" required>
                </div>
                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" required>
                </div>
            </div>
            <label>Reason</label>
            <textarea name="reason" rows="2" placeholder="Short reason (optional)"></textarea>
            <button type="submit">Submit Leave Request</button>
        </form>
    </section>
</div>

<h3>My Leave Requests</h3>
<table class="table">
    <thead>
    <tr><th>Type</th><th>From</th><th>To</th><th>Status</th><th>Admin Note</th><th>Requested</th></tr>
    </thead>
    <tbody>
    <?php while ($lr = $leaveRows->fetch_assoc()): ?>
        <tr>
                <td><?php echo htmlspecialchars($lr["leave_type"]); ?></td>
                <td><?php echo htmlspecialchars($lr["start_date"]); ?></td>
                <td><?php echo htmlspecialchars($lr["end_date"]); ?></td>
                <td><?php echo htmlspecialchars($lr["status"]); ?></td>
                <td><?php echo htmlspecialchars($lr["admin_note"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($lr["created_at"]); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<table class="table">
    <thead>
    <tr>
        <th>ID</th><th>User</th><th>Email</th><th>Phone</th><th>Date</th><th>Slot</th><th>Services</th><th>Amount</th><th>Status</th><th>Created</th><th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($b = $bookings->fetch_assoc()): ?>
        <?php
            $bid = (int)$b["id"];
            $itemsStmt = $conn->prepare("SELECT s.name, bi.quantity FROM booking_items bi JOIN services s ON s.id = bi.service_id WHERE bi.booking_id = ?");
            $itemsStmt->bind_param("i", $bid);
            $itemsStmt->execute();
            $itemsRes = $itemsStmt->get_result();
            $itemsList = [];
            while ($item = $itemsRes->fetch_assoc()) {
                $itemsList[] = htmlspecialchars($item["name"]) . " (x" . $item["quantity"] . ")";
            }
            $itemsStmt->close();
            ?>
            <tr>
                <td>#<?php echo $bid; ?></td>
                <td><?php echo htmlspecialchars($b["full_name"]); ?></td>
                <td><?php echo htmlspecialchars($b["email"]); ?></td>
                <td><?php echo htmlspecialchars($b["phone"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($b["time_slot"]); ?></td>
                <td>
                    <div style="font-size: 0.85em; color: #666;">
                        <?php echo implode(", ", $itemsList); ?>
                    </div>
                </td>
                <td>₹<?php echo number_format((float)$b["total_amount"], 0); ?></td>
                <td><?php echo htmlspecialchars($b["status"]); ?></td>
                <td><?php echo htmlspecialchars($b["created_at"]); ?></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="booking_id" value="<?php echo (int)$b["id"]; ?>">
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

<?php
$leaveStmt->close();
$stmt->close();
require_once "staff_footer.php";
?>

