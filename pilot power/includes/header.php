<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilot Power - Motorbike Rental</title>
    <link rel="stylesheet" href="/pilot%20power/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/pilot%20power/index.php" class="logo">
                <img src="/pilot%20power/images/pilotpower.jpg" alt="Pilot Power Logo">
                PILOT POWER
            </a>
            <button class="hamburger">☰</button>
            <ul class="nav-links">
                <li><a href="/pilot%20power/index.php">Home</a></li>
                <li><a href="/pilot%20power/about.php">About</a></li>
                <li><a href="/pilot%20power/services.php">Fleet</a></li>
                <li><a href="/pilot%20power/contact.php">Contact</a></li>
                
                <?php if (isAdmin()): ?>
                    <li><a href="/pilot%20power/admin/dashboard.php" class="text-primary">Admin CPU</a></li>
                <?php endif; ?>

                <?php if (isLoggedIn()): ?>
                    <li><a href="/pilot%20power/logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</a></li>
                <?php else: ?>
                    <li><a href="/pilot%20power/login.php">Login</a></li>
                    <li><a href="/pilot%20power/register.php" class="btn btn-primary" style="padding: 0.4rem 1rem;">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
