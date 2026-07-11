<?php
require_once "admin_header.php";

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $leaveId = (int)($_POST["leave_id"] ?? 0);
    $note = trim($_POST["admin_note"] ?? "");

    if ($leaveId > 0 && in_array($action, ["approve", "reject"], true)) {
        $newStatus = $action === "approve" ? "Approved" : "Rejected";
        $st = $conn->prepare("UPDATE staff_leave_requests SET status = ?, admin_note = ? WHERE id = ?");
        $st->bind_param("ssi", $newStatus, $note, $leaveId);
        $st->execute();
        $st->close();
        $msg = "Leave request updated.";
        $msgClass = "success";
    }
}

$leaves = $conn->query(
    "SELECT lr.id, lr.leave_type, lr.start_date, lr.end_date, lr.reason, lr.status, lr.admin_note, lr.created_at,
            s.full_name, s.email, s.department
     FROM staff_leave_requests lr
     JOIN staff s ON s.id = lr.staff_id
     ORDER BY lr.id DESC"
);
?>

<section class="hero admin-hero">
    <h1>Staff Leave Requests</h1>
    <p>Approve or reject leave requests submitted by staff.</p>
</section>

<?php if ($msg !== ""): ?>
    <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<table class="table">
    <thead>
    <tr>
        <th>Staff</th><th>Department</th><th>Type</th><th>From</th><th>To</th><th>Status</th><th>Reason</th><th>Admin Note</th><th>Created</th><th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($r = $leaves->fetch_assoc()): ?>
        <tr>
                <td><?php echo htmlspecialchars($r["full_name"]); ?><br><span class="service-meta"><?php echo htmlspecialchars($r["email"]); ?></span></td>
                <td><?php echo htmlspecialchars($r["department"]); ?></td>
                <td><?php echo htmlspecialchars($r["leave_type"]); ?></td>
                <td><?php echo htmlspecialchars($r["start_date"]); ?></td>
                <td><?php echo htmlspecialchars($r["end_date"]); ?></td>
                <td><?php echo htmlspecialchars($r["status"]); ?></td>
                <td><?php echo htmlspecialchars($r["reason"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($r["admin_note"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($r["created_at"]); ?></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="leave_id" value="<?php echo (int)$r["id"]; ?>">
                        <input type="text" name="admin_note" placeholder="Note (optional)" style="width:170px;display:inline-block;margin:0 6px 0 0;">
                        <button class="btn btn-secondary" type="submit" name="action" value="approve" data-confirm="Approve this leave?">Approve</button>
                        <button class="btn" type="submit" name="action" value="reject" data-confirm="Reject this leave?">Reject</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>

