<?php
require_once "config.php";

// Ensure session is active (usually handled in config.php, but safe to check)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["admin_user_id"]) && ($_SESSION["admin_role"] ?? "") === "admin") {
    header("Location: admin_dashboard.php");
    exit;
}

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Query now selects the plain password column for direct comparison
    // Note: Ensure your 'admins' table has a column exactly named 'password'
    $stmt = $conn->prepare("SELECT id, full_name FROM admins WHERE username = ? AND password = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $admin = $res->fetch_assoc();
        
        $_SESSION["admin_user_id"] = (int)$admin["id"];
        $_SESSION["admin_name"] = $admin["full_name"];
        $_SESSION["admin_role"] = "admin";
        
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $msg = "Invalid admin credentials.";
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
    <title>Admin Login | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ Admin</h1>
            <p>Manage users, bookings, feedback and services with complete control.</p>
            <ul>
                <li>Admin-only secure access</li>
                <li>Manage all modules in one panel</li>
                <li>Track business insights quickly</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <h2>Admin Sign In</h2>
            <p>Use your admin username and password.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Admin Username</label>
                <input type="text" name="username" required>
                
                <label>Password</label>
                <input type="password" name="password" required>
                
                <button type="submit">Login as Admin</button>
            </form>
        </section>
    </div>
</section>
</body>
</html>
