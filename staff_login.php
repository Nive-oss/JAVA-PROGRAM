<?php
require_once "config.php";

if (isset($_SESSION["staff_id"])) {
    header("Location: staff_dashboard.php");
    exit;
}

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, full_name, password_hash, department, is_active FROM staff WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $staff = $res->fetch_assoc();
        if (password_verify($password, $staff["password_hash"])) {
            if ((int)$staff["is_active"] === 1) {
                $_SESSION["staff_id"] = (int)$staff["id"];
                $_SESSION["staff_name"] = $staff["full_name"];
                $_SESSION["staff_department"] = $staff["department"];
                header("Location: staff_dashboard.php");
                exit;
            } else {
                $msg = "Your staff account is pending admin approval.";
                $msgClass = "error";
            }
        } else {
            $msg = "Invalid staff email or password.";
            $msgClass = "error";
        }
    } else {
        $msg = "Invalid staff email or password.";
        $msgClass = "error";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ Staff</h1>
            <p>Handle bookings and update service status with confidence.</p>
            <ul>
                <li>View assigned bookings</li>
                <li>Update booking status</li>
                <li>Work by department</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <div class="auth-switch">
                <a class="active" href="staff_login.php">Staff Login</a>
                <a href="staff_register.php">Staff Sign Up</a>
            </div>
            <h2>Staff Sign In</h2>
            <p>Use your staff account provided by admin.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <p class="auth-inline-link"><a href="staff_forgot_password.php">Forgot password?</a></p>
                <button type="submit">Login as Staff</button>
            </form>
            <p><a href="login.php">Back to user login</a></p>
        </section>
    </div>
</section>
</body>
</html>

