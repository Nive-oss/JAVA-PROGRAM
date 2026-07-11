<?php
require_once "admin_auth.php";
$adminName = $_SESSION["admin_name"] ?? "Admin";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMJ Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>TMJ Admin</h2>
        <a href="admin_dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="admin_users.php"><i class="fa-solid fa-users"></i> Users</a>
        <a href="admin_staff.php"><i class="fa-solid fa-user-tie"></i> Staff</a>
        <a href="admin_staff_leaves.php"><i class="fa-solid fa-calendar-days"></i> Staff Leaves</a>
        <a href="admin_bookings.php"><i class="fa-regular fa-calendar-check"></i> Bookings</a>
        <a href="admin_feedback.php"><i class="fa-solid fa-star"></i> Feedback</a>
        <a href="admin_services.php"><i class="fa-solid fa-gem"></i> Services</a>
        <a href="fix_db.php"><i class="fa-solid fa-wrench"></i> Fix Images</a>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> User Site</a>
        <a href="admin_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>
    <section class="admin-main">
        <header class="admin-topbar">
            <h3>Welcome, <?php echo htmlspecialchars($adminName); ?></h3>
        </header>
