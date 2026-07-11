<?php
require_once "auth_check.php";
require_once "config.php"; // Ensure this contains your $conn connection

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $message === "") {
        $msg = "Please fill all required fields.";
        $msgClass = "error";
    } else {
        // DB Insertion Logic
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $msg = "Message received and saved. Our team will contact you soon.";
            $msgClass = "success";
        } else {
            $msg = "Error saving message. Please try again.";
            $msgClass = "error";
        }
        $stmt->close();
    }
}
require_once "includes_header.php";
?>


<section class="hero">
    <p class="hero-badge">Reach Out</p>
    <h1>Get in Touch</h1>
    <p>We would love to hear from you. Let's create something beautiful together.</p>
</section>

<section class="card-grid contact-cards">
    <article class="card">
        <h3><i class="fa-solid fa-phone"></i> Phone</h3>
        <p class="service-meta">+91 9876543210</p>
    </article>
    <article class="card">
        <h3><i class="fa-solid fa-envelope"></i> Email</h3>
        <p class="service-meta">hello@tmj.in</p>
    </article>
    <article class="card">
        <h3><i class="fa-solid fa-location-dot"></i> Address</h3>
        <p class="service-meta">42, Royal Street, Chennai</p>
    </article>
    <article class="card">
        <h3><i class="fa-regular fa-clock"></i> Hours</h3>
        <p class="service-meta">Mon-Sat: 10 AM - 8 PM</p>
    </article>
</section>

<section class="form-card">
    <h2>Send Us a Message</h2>
    <?php if ($msg !== ""): ?>
        <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="row">
            <div>
                <label>Name *</label>
                <input type="text" name="name" required>
            </div>
            <div>
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
        </div>
        <label>Subject</label>
        <input type="text" name="subject">
        <label>Message *</label>
        <textarea name="message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<?php require_once "includes_footer.php"; ?>
