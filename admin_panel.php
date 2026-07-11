<?php
require_once "admin_check.php";
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "make_admin") {
        $uid = (int)($_POST["user_id"] ?? 0);
        if ($uid > 0) {
            $st = $conn->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
            $st->bind_param("i", $uid);
            $st->execute();
            $st->close();
            $msg = "User promoted to admin.";
            $msgClass = "success";
        }
    } elseif ($action === "delete_user") {
        $uid = (int)($_POST["user_id"] ?? 0);
        if ($uid > 0 && $uid !== (int)$_SESSION["user_id"]) {
            $st = $conn->prepare("DELETE FROM users WHERE id = ?");
            $st->bind_param("i", $uid);
            $st->execute();
            $st->close();
            $msg = "User deleted successfully.";
            $msgClass = "success";
        } else {
            $msg = "You cannot delete your own account.";
            $msgClass = "error";
        }
    } elseif ($action === "booking_status") {
        $bookingId = (int)($_POST["booking_id"] ?? 0);
        $status = $_POST["status"] ?? "Pending";
        $allowedStatus = ["Pending", "Confirmed", "Completed", "Cancelled"];
        if ($bookingId > 0 && in_array($status, $allowedStatus, true)) {
            $st = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $st->bind_param("si", $status, $bookingId);
            $st->execute();
            $st->close();
            $msg = "Booking status updated.";
            $msgClass = "success";
        }
    } elseif ($action === "delete_feedback") {
        $fid = (int)($_POST["feedback_id"] ?? 0);
        if ($fid > 0) {
            $st = $conn->prepare("DELETE FROM feedback WHERE id = ?");
            $st->bind_param("i", $fid);
            $st->execute();
            $st->close();
            $msg = "Feedback removed.";
            $msgClass = "success";
        }
    }
}

$userCount = (int)$conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()["c"];
$bookingCount = (int)$conn->query("SELECT COUNT(*) AS c FROM bookings")->fetch_assoc()["c"];
$feedbackCount = (int)$conn->query("SELECT COUNT(*) AS c FROM feedback")->fetch_assoc()["c"];
$revenue = (float)$conn->query("SELECT COALESCE(SUM(total_amount), 0) AS total FROM bookings")->fetch_assoc()["total"];

$users = $conn->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY id DESC");
$bookings = $conn->query(
    "SELECT b.id, u.full_name, b.booking_date, b.time_slot, b.total_amount, b.status, b.staff_id, s.full_name AS staff_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     LEFT JOIN staff s ON s.id = b.staff_id
     ORDER BY b.id DESC"
);
$feedbacks = $conn->query(
    "SELECT f.id, u.full_name, f.category, f.rating, f.message, f.created_at
     FROM feedback f JOIN users u ON u.id = f.user_id ORDER BY f.id DESC"
);

require_once "includes_header.php";
?>

<section class="hero">
    <h1>Admin Panel</h1>
    <p>Manage users, bookings and feedback from one screen.</p>
</section>

<?php if ($msg !== ""): ?>
    <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<section class="admin-stats">
    <article class="stat-card"><p>Total Users</p><h3><?php echo $userCount; ?></h3></article>
    <article class="stat-card"><p>Total Bookings</p><h3><?php echo $bookingCount; ?></h3></article>
    <article class="stat-card"><p>Total Feedback</p><h3><?php echo $feedbackCount; ?></h3></article>
    <article class="stat-card"><p>Revenue</p><h3>₹<?php echo number_format($revenue, 0); ?></h3></article>
</section>

<h3>Manage Users</h3>
<table class="table">
    <thead>
    <tr>
        <th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($u["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($u["email"]); ?></td>
            <td><?php echo htmlspecialchars($u["role"]); ?></td>
            <td><?php echo htmlspecialchars($u["created_at"]); ?></td>
            <td>
                <?php if ($u["role"] !== "admin"): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="make_admin">
                        <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                        <button type="submit" class="btn btn-secondary">Make Admin</button>
                    </form>
                <?php endif; ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<br><h3>Manage Bookings</h3>
<table class="table">
    <thead>
    <tr>
        <th>ID</th><th>User</th><th>Date</th><th>Slot</th><th>Amount</th><th>Assigned Staff</th><th>Status</th><th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($b = $bookings->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo (int)$b["id"]; ?></td>
            <td><?php echo htmlspecialchars($b["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
            <td><?php echo htmlspecialchars($b["time_slot"]); ?></td>
            <td>₹<?php echo number_format((float)$b["total_amount"], 0); ?></td>
            <td><?php echo htmlspecialchars($b["staff_name"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($b["status"]); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="action" value="booking_status">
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

<br><h3>Manage Feedback</h3>
<table class="table">
    <thead>
    <tr>
        <th>User</th><th>Category</th><th>Rating</th><th>Message</th><th>Date</th><th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($f = $feedbacks->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($f["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($f["category"]); ?></td>
            <td><?php echo (int)$f["rating"]; ?>/5</td>
            <td><?php echo htmlspecialchars($f["message"]); ?></td>
            <td><?php echo htmlspecialchars($f["created_at"]); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_feedback">
                    <input type="hidden" name="feedback_id" value="<?php echo (int)$f["id"]; ?>">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "includes_footer.php"; ?>
