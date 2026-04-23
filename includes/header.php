<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$isLoggedIn = isset($_SESSION['user_id']) || isset($_SESSION['email']);
$userName = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zhuren Tech Solutions</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --navy: #001f3f;
    --gold: #F4C430;
    --glass-navy: rgba(0, 31, 63, 0.95);
}

* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--glass-navy);
    backdrop-filter: blur(10px);
    padding: 0 8%;
    height: 64px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo img { height: 32px; transition: opacity 0.3s; }

/* Desktop Navigation */
nav { display: flex; align-items: center; gap: 32px; }

nav a {
    text-decoration: none;
    color: rgba(255, 255, 255, 0.8);
    font-size: 13px;
    font-weight: 500;
    transition: 0.3s;
}
nav a:hover { color: var(--gold); }

/* Utility & CTA Section */
.nav-utilities { display: flex; align-items: center; gap: 24px; }

/* Big Tech Contact Button */
.btn-contact {
    background: var(--gold);
    color: var(--navy);
    padding: 8px 18px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-contact:hover {
    background: #fff;
    transform: scale(1.05);
}

.icon-link {
    color: white;
    text-decoration: none;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
}

/* User Account Dropdown */
.profile-box { position: relative; }
.profile-dropdown {
    position: absolute;
    top: 45px;
    right: 0;
    background: #ffffff;
    width: 220px;
    border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    display: none;
    padding: 8px;
    z-index: 2000;
}
.profile-box.active .profile-dropdown { display: block; }

.user-info-header { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; margin-bottom: 5px; }
.user-info-header h4 { font-size: 14px; color: var(--navy); }

.profile-dropdown a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    text-decoration: none;
    color: #444;
    font-size: 14px;
    border-radius: 8px;
}
.profile-dropdown a:hover { background: #f8f9fa; }

.menu-toggle { display: none; font-size: 22px; color: white; cursor: pointer; }

@media (max-width: 768px) {
    nav { 
        display: none; 
        position: absolute; top: 64px; left: 0; width: 100%; 
        background: var(--navy); flex-direction: column; 
        padding: 20px; gap: 20px;
        text-align: center;
    }
    .navbar.active nav { display: flex; }
    .menu-toggle { display: block; }
    .btn-contact { display: none; } 
}
</style>
</head>

<body>

<header class="navbar">
    <div class="logo">
        <a href="index.php"><img src="assets/img/logo edited.png" alt="Zhuren Tech"></a>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#about">About Us</a>
        <a href="offers.php">Products</a>
        <a href="services.php">Services</a> 
        <a href="job_order_tracking.php">Track Job Order</a>
    </nav>

    <div class="nav-utilities">
        <a href="contact.php" class="btn-contact">Contact Us</a>

               
        <i class="fas fa-bars menu-toggle"></i>
    </div>
</header>

<script>
const menuToggle = document.querySelector('.menu-toggle');
const navbar = document.querySelector('.navbar');
const profileBox = document.querySelector('.profile-box');

menuToggle.addEventListener('click', () => navbar.classList.toggle('active'));

profileBox.addEventListener('click', (e) => {
    e.stopPropagation();
    profileBox.classList.toggle('active');
});

document.addEventListener('click', () => {
    profileBox.classList.remove('active');
});
</script>