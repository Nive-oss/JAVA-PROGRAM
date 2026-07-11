<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION["full_name"] ?? "Guest";
$profileImage = $_SESSION["profile_image"] ?? "";
$role = $_SESSION["role"] ?? "user";

if (isset($_SESSION["user_id"]) && isset($conn)) {
    $userFetch = $conn->prepare("SELECT full_name, profile_image, role FROM users WHERE id = ?");
    $userFetch->bind_param("i", $_SESSION["user_id"]);
    $userFetch->execute();
    $userRes = $userFetch->get_result();
    if ($userRes->num_rows === 1) {
        $dbUser = $userRes->fetch_assoc();
        $username = $dbUser["full_name"];
        $profileImage = $dbUser["profile_image"] ?? "";
        $role = $dbUser["role"] ?? "user";
        $_SESSION["full_name"] = $username;
        $_SESSION["profile_image"] = $profileImage;
        $_SESSION["role"] = $role;
    }
    $userFetch->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMJ - Style Grace Elegance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        :root{
            /* Optional background images (put files in assets/images/ or point $imageBaseUrl to your domain) */
            --tmj-body-bg: url("<?php echo htmlspecialchars(tmj_image_url('bg-body.svg')); ?>");
            --tmj-hero-bg: url("<?php echo htmlspecialchars(tmj_image_url('bg-hero.svg')); ?>");
        }
    </style>
</head>
<body>
<header class="top-nav">
    <div class="brand">TMJ <span>Style . Grace . Elegance</span></div>
    <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open Menu">
        <i class="fa-solid fa-bars"></i>
    </button>
    <nav class="menu" id="mobile-menu">
        <a href="dashboard.php">Home</a>
        <a href="services.php?category=Tailoring">Tailoring</a>
        <a href="services.php?category=Makeup">Makeup</a>
        <a href="services.php?category=Jewellery">Jewellery</a>
        <a href="booking.php">Booking</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="feedback.php">Feedback</a>
        <a href="profile.php">Profile</a>
        <?php if ($role === "admin"): ?>
            <a href="admin_dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a class="only-mobile" href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
    <div class="profile">
        <?php if ($profileImage !== "" && file_exists(__DIR__ . "/" . $profileImage)): ?>
            <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile" class="profile-pic">
        <?php else: ?>
            <i class="fa-regular fa-user"></i>
        <?php endif; ?>
        <span><?php echo htmlspecialchars($username); ?></span>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a class="btn-logout" href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</header>
<div class="menu-overlay" id="menu-overlay"></div>
<main class="page-wrap">
