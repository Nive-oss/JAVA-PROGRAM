<?php
require_once "config.php";

$msg = "";
$msgClass = "";
$resetLinkForTesting = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");

    if ($email === "") {
        $msg = "Please enter your staff email address.";
        $msgClass = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email FROM staff WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $staff = $result->fetch_assoc();
            $staffId = (int)$staff["id"];
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);

            $insert = $conn->prepare(
                "INSERT INTO password_resets (staff_id, token_hash, expires_at, used)
                 VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE), 0)"
            );
            $insert->bind_param("is", $staffId, $tokenHash);
            $insert->execute();
            $insert->close();

            $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
            $host = $_SERVER["HTTP_HOST"] ?? "localhost";
            $baseUrl = $scheme . "://" . $host . rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
            $resetLink = $baseUrl . "/staff_reset_password.php?token=" . urlencode($token);

            $subject = "TMJ Staff Password Reset";
            $message = "Hello " . $staff["full_name"] . ",\n\n"
                . "Click the link below to reset your staff account password (valid for 30 minutes):\n"
                . $resetLink . "\n\n"
                . "If you did not request this, ignore this email.\n\nTMJ Staff Support";

            $headers = "From: " . $mailFromName . " <" . $mailFrom . ">\r\n"
                . "Reply-To: " . $mailFrom . "\r\n"
                . "X-Mailer: PHP/" . phpversion();

            $mailSent = mail($staff["email"], $subject, $message, $headers);
            if (!$mailSent) {
                $resetLinkForTesting = $resetLink;
                $msg = "Email could not be sent. For testing, use the reset link below.";
                $msgClass = "error";
            } else {
                $invalidateOld = $conn->prepare(
                    "UPDATE password_resets SET used = 1 WHERE staff_id = ? AND used = 0"
                );
                $invalidateOld->bind_param("i", $staffId);
                $invalidateOld->execute();
                $invalidateOld->close();

                $msg = "If this email is a registered staff account, a reset link has been sent.";
                $msgClass = "success";
            }
        } else {
            // Generic message for security.
            $msg = "If this email is a registered staff account, a reset link has been sent.";
            $msgClass = "success";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Forgot Password | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ Staff</h1>
            <p>Recover your staff account securely.</p>
            <ul>
                <li>Enter your staff email</li>
                <li>Follow the reset link</li>
                <li>Update your password</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <h2>Staff Forgot Password</h2>
            <p>Enter your registered staff email to receive a reset link.</p>
            <?php if ($msg !== ""): ?>
                <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required>
                <button type="submit">Send Reset Link</button>
            </form>
            <?php if ($resetLinkForTesting !== ""): ?>
                <div class="msg error" style="margin-top: 12px;">
                    Reset link (test):
                    <div style="margin-top: 6px;">
                        <a href="<?php echo htmlspecialchars($resetLinkForTesting); ?>" target="_blank" style="color: var(--primary); font-weight: 700;">
                            Open reset page
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            <p><a href="staff_login.php">Back to Staff Login</a></p>
        </section>
    </div>
</section>
</body>
</html>
