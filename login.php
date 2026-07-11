<?php
require_once "config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$msg = "";
$msgClass = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, full_name, password_hash, role, profile_image FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password_hash"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"] ?? "user";
            $_SESSION["profile_image"] = $user["profile_image"] ?? "";
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg = "Invalid email or password.";
    $msgClass = "error";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ</h1>
            <p>Style. Grace. Elegance.</p>
            <ul>
                <li>Premium tailoring assistance</li>
                <li>Professional makeup booking</li>
                <li>Exclusive jewellery collections</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <div class="auth-switch">
                <a class="active" href="login.php">Login</a>
                <a href="register.php">Sign Up</a>
            </div>
            <h2>Sign in</h2>
            <p>Access your personal style journey.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" placeholder="your@email.com" required>
                <label>Password</label>
                <input type="password" name="password" required>
                <p class="auth-inline-link"><a href="forgot_password.php">Forgot password?</a></p>
                <button type="submit">Sign In to TMJ</button>
            </form>
            <p>New user? <a href="register.php">Create account</a></p>
        </section>
    </div>
</section>
</body>
</html>
