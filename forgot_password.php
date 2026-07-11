<?php
require_once "config.php";

$msg = "";
$msgClass = "";
$resetLinkForTesting = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");

    if ($email === "") {
        $msg = "Please enter your email address.";
        $msgClass = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $userId = (int)$user["id"];
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);

            $insert = $conn->prepare(
                "INSERT INTO password_resets (user_id, token_hash, expires_at, used)
                 VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE), 0)"
            );
            $insert->bind_param("is", $userId, $tokenHash);
            $insert->execute();
            $insert->close();

            // Build a correct base URL even if the folder name has spaces.
            $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
            $host = $_SERVER["HTTP_HOST"] ?? "localhost";
            $baseUrl = $scheme . "://" . $host . rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
            $resetLink = $baseUrl . "/reset_password.php?token=" . urlencode($token);

            $subject = "TMJ Password Reset";
            $message = "Hello " . $user["full_name"] . ",\n\n"
                . "Click the link below to reset your password (valid for 30 minutes):\n"
                . $resetLink . "\n\n"
                . "If you did not request this, ignore this email.\n\nTMJ Support";

            $headers = "From: " . $mailFromName . " <" . $mailFrom . ">\r\n"
                . "Reply-To: " . $mailFrom . "\r\n"
                . "X-Mailer: PHP/" . phpversion();

            // Try sending mail. If mail() isn't configured on your machine,
            // show the link for testing instead of failing silently.
            $mailSent = mail($user["email"], $subject, $message, $headers);
            if (!$mailSent) {
                error_log("[TMJ] Password reset mail() failed for email=" . $user["email"] . " resetLink=" . $resetLink);
                $resetLinkForTesting = $resetLink;
                $msg = "Email could not be sent from the server right now. For testing, use this reset link below.";
                $msgClass = "error";
            } else {
                // Invalidate old (unused) reset tokens for this user only after successful send.
                $invalidateOld = $conn->prepare(
                    "UPDATE password_resets SET used = 1 WHERE user_id = ? AND used = 0"
                );
                $invalidateOld->bind_param("i", $userId);
                $invalidateOld->execute();
                $invalidateOld->close();

                $msg = "If this email is registered, a reset link has been sent.";
                $msgClass = "success";
            }
        }
        $stmt->close();

        if ($result->num_rows !== 1) {
            // Generic message for security.
            $msg = "If this email is registered, a reset link has been sent.";
            $msgClass = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | TMJ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<section class="auth-page">
    <div class="auth-shell">
        <aside class="auth-left">
            <h1>TMJ</h1>
            <p>Recover your account securely in just a few steps.</p>
            <ul>
                <li>Enter your registered email</li>
                <li>Open reset link from mailbox</li>
                <li>Set a new password and login</li>
            </ul>
        </aside>
        <section class="auth-wrap form-card auth-right">
            <h2>Forgot Password</h2>
            <p>Enter your registered email to receive a password reset link.</p>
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
            <p><a href="login.php">Back to Login</a></p>
        </section>
    </div>
</section>
</body>
</html>
