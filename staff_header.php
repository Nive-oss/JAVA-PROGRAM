<?php
require_once "staff_auth.php";
$staffName = $_SESSION["staff_name"] ?? "Staff";
$staffDept = $_SESSION["staff_department"] ?? "Other";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMJ Staff Panel</title>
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
        <h2>TMJ Staff</h2>
        <a href="staff_dashboard.php"><i class="fa-solid fa-clipboard-check"></i> My Bookings</a>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> User Site</a>
        <a href="staff_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>
    <section class="admin-main">
        <header class="admin-topbar">
            <h3><?php echo htmlspecialchars($staffName); ?> · <?php echo htmlspecialchars($staffDept); ?></h3>
        </header>

