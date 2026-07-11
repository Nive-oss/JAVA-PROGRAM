<?php
require_once "auth_check.php";
$userId = (int)$_SESSION["user_id"];
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = $_POST["category"] ?? "General";
    $rating = (int)($_POST["rating"] ?? 0);
    $message = trim($_POST["message"] ?? "");

    if ($rating < 1 || $rating > 5 || $message === "") {
        $msg = "Please provide valid rating and message.";
        $msgClass = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, category, rating, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $userId, $category, $rating, $message);
        if ($stmt->execute()) {
            $msg = "Thank you! Feedback submitted successfully.";
            $msgClass = "success";
        } else {
            $msg = "Could not submit feedback.";
            $msgClass = "error";
        }
        $stmt->close();
    }
}

$myFeedback = $conn->prepare(
    "SELECT category, rating, message, created_at
     FROM feedback WHERE user_id = ? ORDER BY id DESC LIMIT 10"
);
$myFeedback->bind_param("i", $userId);
$myFeedback->execute();
$rows = $myFeedback->get_result();

require_once "includes_header.php";
?>

<section class="hero">
    <h1>Share Your Experience</h1>
    <p>Your feedback helps us improve our tailoring, makeup and jewellery service quality.</p>
</section>

<section class="form-card">
    <?php if ($msg !== ""): ?>
        <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Category</label>
        <select name="category">
            <option>Tailoring</option>
            <option>Makeup</option>
            <option>Jewellery</option>
            <option>General</option>
        </select>

        <label>Your Rating *</label>
        <div class="stars">
            <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
            <input type="radio" id="star1" name="rating" value="1" required><label for="star1">★</label>
        </div>

        <label>Message *</label>
        <textarea name="message" rows="4" placeholder="Tell us about your experience..." required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>
</section>

<h3>Your Recent Feedback</h3>
<table class="table">
    <thead>
    <tr>
        <th>Category</th>
        <th>Rating</th>
        <th>Message</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($rows->num_rows === 0): ?>
        <tr><td colspan="4">No feedback submitted yet.</td></tr>
    <?php else: ?>
        <?php while ($f = $rows->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($f["category"]); ?></td>
                <td><?php echo str_repeat("★", (int)$f["rating"]); ?></td>
                <td><?php echo htmlspecialchars($f["message"]); ?></td>
                <td><?php echo htmlspecialchars($f["created_at"]); ?></td>
            </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php
$myFeedback->close();
require_once "includes_footer.php";
?>
