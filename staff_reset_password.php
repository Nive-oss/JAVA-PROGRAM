<?php
require_once "config.php";

$token = $_GET["token"] ?? "";
$msg = "";
$msgClass = "";
$validReset = null;

if ($token !== "") {
    $tokenHash = hash("sha256", $token);
    $stmt = $conn->prepare(
        "SELECT pr.id, pr.staff_id
         FROM password_resets pr
         WHERE pr.token_hash = ? AND pr.used = 0 AND pr.expires_at > NOW() AND pr.staff_id IS NOT NULL
         LIMIT 1"
    );
    $stmt->bind_param("s", $tokenHash);
    $stmt->execute();
    $validReset = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postToken = $_POST["token"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($postToken === "") {
        $msg = "Invalid reset request.";
        $msgClass = "error";
    } elseif ($password === "" || strlen($password) < 6) {
        $msg = "Password must be at least 6 characters.";
        $msgClass = "error";
    } elseif ($password !== $confirmPassword) {
        $msg = "Passwords do not match.";
        $msgClass = "error";
    } else {
        $postHash = hash("sha256", $postToken);
        $check = $conn->prepare(
            "SELECT id, staff_id
             FROM password_resets
             WHERE token_hash = ? AND used = 0 AND expires_at > NOW() AND staff_id IS NOT NULL
             LIMIT 1"
        );
        $check->bind_param("s", $postHash);
        $check->execute();
        $resetRow = $check->get_result()->fetch_assoc();
        $check->close();

        if ($resetRow) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $staffId = (int)$resetRow["staff_id"];
            $resetId = (int)$resetRow["id"];

            $upStaff = $conn->prepare("UPDATE staff SET password_hash = ? WHERE id = ?");
            $upStaff->bind_param("si", $newHash, $staffId);
            $upStaff->execute();
            $upStaff->close();

            $upReset = $conn->prepare("UPDATE password_resets SET used = 1 WHERE id = ?");
            $upReset->bind_param("i", $resetId);
            $upReset->execute();
            $upReset->close();

            $invalidateOthers = $conn->prepare(
                "UPDATE password_resets SET used = 1 WHERE staff_id = ? AND used = 0"
            );
            $invalidateOthers->bind_param("i", $staffId);
            $invalidateOthers->execute();
            $invalidateOthers->close();

            $msg = "Staff password reset successful. You can login now.";
            $msgClass = "success";
            $validReset = null;
        } else {
            $msg = "This reset link is invalid or expired.";
            $msgClass = "error";
            $validReset = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Reset Password | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ Staff</h1>
            <p>Create a new secure password for your staff account.</p>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <h2>Staff Reset Password</h2>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>

            <?php if ($validReset): ?>
                <form method="POST">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <label>New Password</label>
                    <input type="password" name="password" required>
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                    <button type="submit">Update Staff Password</button>
                </form>
            <?php else: ?>
                <p>Reset link is invalid or expired. Please request a new one.</p>
            <?php endif; ?>
            <p><a href="staff_login.php">Back to Staff Login</a></p>
        </section>
    </div>
</section>
</body>
</html>
