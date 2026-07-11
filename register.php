<?php
require_once "config.php";

$msg = "";
$msgClass = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $msg = "Please fill all required fields.";
        $msgClass = "error";
    } elseif ($password !== $confirmPassword) {
        $msg = "Passwords do not match.";
        $msgClass = "error";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $exists = $checkStmt->get_result()->num_rows > 0;
        $checkStmt->close();

        if ($exists) {
            $msg = "Email already registered. Please login.";
            $msgClass = "error";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $conn->prepare(
                "INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)"
            );
            $insertStmt->bind_param("ssss", $name, $email, $phone, $hashed);
            if ($insertStmt->execute()) {
                $msg = "Registration successful. Please login.";
                $msgClass = "success";
            } else {
                $msg = "Registration failed. Try again.";
                $msgClass = "error";
            }
            $insertStmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ</h1>
            <p>Create your account and manage all your beauty and style bookings in one place.</p>
            <ul>
                <li>Track bookings instantly</li>
                <li>Add services to cart</li>
                <li>Submit ratings and feedback</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <div class="auth-switch">
                <a href="login.php">Login</a>
                <a class="active" href="register.php">Sign Up</a>
            </div>
            <h2>Create Account</h2>
            <p>Start your tailoring, makeup and jewellery experience.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Full Name *</label>
                <input type="text" name="full_name" required>
                <label>Email *</label>
                <input type="email" name="email" required>
                <label>Phone</label>
                <input type="text" name="phone">
                <div class="row">
                    <div>
                        <label>Password *</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                </div>
                <button type="submit">Sign Up</button>
            </form>
            <p>Already have account? <a href="login.php">Login</a></p>
        </section>
    </div>
</section>
</body>
</html>
