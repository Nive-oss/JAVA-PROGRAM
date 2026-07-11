<?php
require_once "admin_header.php";

$userCount = (int)$conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()["c"];
$bookingCount = (int)$conn->query("SELECT COUNT(*) AS c FROM bookings")->fetch_assoc()["c"];
$feedbackCount = (int)$conn->query("SELECT COUNT(*) AS c FROM feedback")->fetch_assoc()["c"];
$serviceCount = (int)$conn->query("SELECT COUNT(*) AS c FROM services")->fetch_assoc()["c"];
$revenue = (float)$conn->query("SELECT COALESCE(SUM(total_amount),0) AS t FROM bookings")->fetch_assoc()["t"];

$latestBookings = $conn->query(
    "SELECT b.id, u.full_name, b.booking_date, b.time_slot, b.status
     FROM bookings b JOIN users u ON u.id = b.user_id
     ORDER BY b.id DESC LIMIT 6"
);
?>

<section class="hero admin-hero">
    <h1>Admin Dashboard</h1>
    <p>Manage every module from one beautiful control center.</p>
</section>

<section class="admin-stats">
    <article class="stat-card"><p>Total Users</p><h3><?php echo $userCount; ?></h3></article>
    <article class="stat-card"><p>Total Bookings</p><h3><?php echo $bookingCount; ?></h3></article>
    <article class="stat-card"><p>Total Feedback</p><h3><?php echo $feedbackCount; ?></h3></article>
    <article class="stat-card"><p>Total Services</p><h3><?php echo $serviceCount; ?></h3></article>
    <article class="stat-card"><p>Revenue</p><h3>₹<?php echo number_format($revenue, 0); ?></h3></article>
</section>

<h3>Recent Bookings</h3>
<table class="table">
    <thead>
    <tr><th>ID</th><th>User</th><th>Date</th><th>Slot</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php while ($b = $latestBookings->fetch_assoc()): ?>
        <tr>
                <td>#<?php echo (int)$b["id"]; ?></td>
                <td><?php echo htmlspecialchars($b["full_name"]); ?></td>
                <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($b["time_slot"]); ?></td>
                <td><?php echo htmlspecialchars($b["status"]); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>
