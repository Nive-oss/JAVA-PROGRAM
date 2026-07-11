<?php
require_once "auth_check.php";
$userId = (int)$_SESSION["user_id"];
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "") {
        $msg = "Name is required.";
        $msgClass = "error";
    } else {
        $currentImage = $_SESSION["profile_image"] ?? "";
        $newImagePath = $currentImage;

        if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK) {
            $allowed = ["image/jpeg", "image/png", "image/webp"];
            $fileType = mime_content_type($_FILES["profile_image"]["tmp_name"]);
            if (!in_array($fileType, $allowed, true)) {
                $msg = "Only JPG, PNG, WEBP files are allowed.";
                $msgClass = "error";
            } else {
                $uploadDir = __DIR__ . "/uploads/profiles";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $extension = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
                $filename = "user_" . $userId . "_" . time() . "." . strtolower($extension);
                $targetPath = $uploadDir . "/" . $filename;
                if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetPath)) {
                    $newImagePath = "uploads/profiles/" . $filename;
                } else {
                    $msg = "Image upload failed.";
                    $msgClass = "error";
                }
            }
        }

        if ($msgClass !== "error") {
            $up = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, profile_image = ? WHERE id = ?");
            $up->bind_param("sssi", $name, $phone, $newImagePath, $userId);
            if ($up->execute()) {
                $_SESSION["full_name"] = $name;
                $_SESSION["profile_image"] = $newImagePath;
                $msg = "Profile updated successfully.";
                $msgClass = "success";
            } else {
                $msg = "Could not update profile.";
                $msgClass = "error";
            }
            $up->close();
        }
    }
}

$q = $conn->prepare("SELECT full_name, email, phone, profile_image FROM users WHERE id = ?");
$q->bind_param("i", $userId);
$q->execute();
$user = $q->get_result()->fetch_assoc();
$q->close();

require_once "includes_header.php";
?>

<section class="hero">
    <h1>My Profile</h1>
    <p>Update your name, phone and profile image.</p>
</section>

<section class="form-card">
    <?php if ($msg !== ""): ?>
        <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user["full_name"] ?? ""); ?>" required>

        <label>Email</label>
        <input type="email" value="<?php echo htmlspecialchars($user["email"] ?? ""); ?>" readonly>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>">

        <label>Profile Image</label>
        <input type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp">

        <?php if (!empty($user["profile_image"]) && file_exists(__DIR__ . "/" . $user["profile_image"])): ?>
            <p>Current Image:</p>
            <img class="profile-pic" src="<?php echo htmlspecialchars($user["profile_image"]); ?>" alt="Current profile">
        <?php endif; ?>
        <br><br>
        <button type="submit">Update Profile</button>
    </form>
</section>

<?php require_once "includes_footer.php"; ?>
