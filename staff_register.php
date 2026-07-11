<?php
require_once "config.php";

if (isset($_SESSION["staff_id"])) {
    header("Location: staff_dashboard.php");
    exit;
}

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = $_POST["department"] ?? "Other";
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $allowedDept = ["Tailoring", "Makeup", "Jewellery", "Reception", "Other"];

    if ($name === "" || $email === "" || $password === "") {
        $msg = "Please fill in all required fields.";
        $msgClass = "error";
    } elseif ($password !== $confirmPassword) {
        $msg = "Passwords do not match.";
        $msgClass = "error";
    } elseif (!in_array($department, $allowedDept, true)) {
        $msg = "Invalid department selected.";
        $msgClass = "error";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // By default, staff registered via signup might need admin approval? 
        // For now, I'll set is_active to 0 (pending) or 1 (active). 
        // Given the prompt "admin can view details", I'll set is_active=0 so admin can approve.
        $st = $conn->prepare(
            "INSERT INTO staff (full_name, email, phone, department, password_hash, is_active) VALUES (?, ?, ?, ?, ?, 0)"
        );
        $st->bind_param("sssss", $name, $email, $phone, $department, $hash);
        
        if ($st->execute()) {
            $msg = "Registration successful! Your account is now pending admin approval. You can login once an admin activates your account.";
            $msgClass = "success";
        } else {
            $msg = "Could not register. Email might already exist.";
            $msgClass = "error";
        }
        $st->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>Join TMJ Staff</h1>
            <p>Apply to become part of our professional team.</p>
            <ul>
                <li>Tailoring experts</li>
                <li>Makeup artists</li>
                <li>Jewellery consultants</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <div class="auth-switch">
                <a href="staff_login.php">Staff Login</a>
                <a class="active" href="staff_register.php">Staff Sign Up</a>
            </div>
            <h2>Staff Sign Up</h2>
            <p>Create your staff application account.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="John Doe" required>

                <div class="row">
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" placeholder="john@tmj.com" required>
                    </div>
                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="9876543210">
                    </div>
                </div>

                <label>Department</label>
                <select name="department" required>
                    <option value="Tailoring">Tailoring</option>
                    <option value="Makeup">Makeup</option>
                    <option value="Jewellery">Jewellery</option>
                    <option value="Reception">Reception</option>
                    <option value="Other">Other</option>
                </select>

                <div class="row">
                    <div>
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                </div>

                <button type="submit">Submit Application</button>
            </form>
            <p>Already have a staff account? <a href="staff_login.php">Login here</a></p>
        </section>
    </div>
</section>
</body>
</html>
