<?php
require_once "admin_header.php";
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $uid = (int)($_POST["user_id"] ?? 0);

    if ($action === "make_admin" && $uid > 0) {
        $st = $conn->prepare("UPDATE users SET role='admin' WHERE id=?");
        $st->bind_param("i", $uid);
        $st->execute();
        $st->close();
        $msg = "User promoted to admin.";
        $msgClass = "success";
    } elseif ($action === "delete_user" && $uid > 0 && $uid !== (int)$_SESSION["admin_user_id"]) {
        $st = $conn->prepare("DELETE FROM users WHERE id=?");
        $st->bind_param("i", $uid);
        $st->execute();
        $st->close();
        $msg = "User deleted.";
        $msgClass = "success";
    } else {
        $msg = "Invalid action.";
        $msgClass = "error";
    }
}

$users = $conn->query("SELECT id, full_name, email, phone, role, created_at FROM users ORDER BY id DESC");
?>

<h2>Manage Users</h2>
<?php if ($msg !== ""): ?><div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<table class="table">
    <thead>
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($u["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($u["email"]); ?></td>
            <td><?php echo htmlspecialchars($u["phone"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($u["role"]); ?></td>
            <td><?php echo htmlspecialchars($u["created_at"]); ?></td>
            <td>
                <?php if ($u["role"] !== "admin"): ?>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="action" value="make_admin">
                        <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                        <button type="submit" class="btn btn-secondary">Make Admin</button>
                    </form>
                <?php endif; ?>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>
