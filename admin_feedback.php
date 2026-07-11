<?php
require_once "admin_header.php";
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fid = (int)($_POST["feedback_id"] ?? 0);
    if ($fid > 0) {
        $st = $conn->prepare("DELETE FROM feedback WHERE id=?");
        $st->bind_param("i", $fid);
        $st->execute();
        $st->close();
        $msg = "Feedback deleted.";
        $msgClass = "success";
    }
}

$feedbacks = $conn->query(
    "SELECT f.id, u.full_name, u.email, f.category, f.rating, f.message, f.created_at
     FROM feedback f JOIN users u ON u.id = f.user_id ORDER BY f.id DESC"
);
?>

<h2>Manage Feedback</h2>
<?php if ($msg !== ""): ?><div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<table class="table">
    <thead>
    <tr><th>User</th><th>Email</th><th>Category</th><th>Rating</th><th>Message</th><th>Date</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php while ($f = $feedbacks->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($f["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($f["email"]); ?></td>
            <td><?php echo htmlspecialchars($f["category"]); ?></td>
            <td><?php echo (int)$f["rating"]; ?>/5</td>
            <td><?php echo htmlspecialchars($f["message"]); ?></td>
            <td><?php echo htmlspecialchars($f["created_at"]); ?></td>
            <td>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="feedback_id" value="<?php echo (int)$f["id"]; ?>">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>
