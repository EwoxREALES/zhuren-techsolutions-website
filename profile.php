<?php
session_start();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';

// Mock data - replace with your database fetch logic
$userName = $_SESSION['full_name'] ?? "User Name";
$userEmail = $_SESSION['email'] ?? "user@example.com";
$userJoined = "January 2026"; 
?>

<style>
.profile-container {
    padding: 60px 8%;
    background: #001f3f; /* Matches your Products.php background */
    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.profile-card {
    background: white;
    width: 100%;
    max-width: 800px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    display: flex;
    flex-wrap: wrap;
}

.profile-sidebar {
    background: #f8f9fa;
    width: 30%;
    padding: 40px 20px;
    text-align: center;
    border-right: 1px solid #eee;
}

.profile-main {
    width: 70%;
    padding: 40px;
}

.avatar-circle {
    width: 100px;
    height: 100px;
    background: #F4C430;
    color: #001f3f;
    font-size: 40px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0 auto 15px;
}

.profile-sidebar h3 { color: #001f3f; margin-bottom: 5px; }
.profile-sidebar p { color: #666; font-size: 14px; }

.info-group { margin-bottom: 25px; }
.info-group label { 
    display: block; 
    font-size: 12px; 
    text-transform: uppercase; 
    color: #f08343; /* Your system's orange accent */
    font-weight: bold;
    margin-bottom: 5px;
}
.info-group p { 
    font-size: 18px; 
    color: #001f3f; 
    font-weight: 500;
    border-bottom: 2px solid #f4f6f9;
    padding-bottom: 5px;
}

.profile-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.edit-btn {
    background: #F4C430;
    color: #001f3f;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.edit-btn:hover { background: #e3b21f; transform: translateY(-2px); }

@media (max-width: 768px) {
    .profile-sidebar, .profile-main { width: 100%; }
    .profile-sidebar { border-right: none; border-bottom: 1px solid #eee; }
}
</style>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-sidebar">
            <div class="avatar-circle">
                <?= strtoupper(substr($userName, 0, 1)) ?>
            </div>
            <h3><?= htmlspecialchars($userName) ?></h3>
            <p>Customer Account</p>
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">
            <p><i class="fa-solid fa-calendar-days"></i> Joined: <?= $userJoined ?></p>
        </div>

        <div class="profile-main">
            <h2 style="color: #001f3f; margin-bottom: 30px;">Account Settings</h2>
            
            <div class="info-group">
                <label>Full Name</label>
                <p><?= htmlspecialchars($userName) ?></p>
            </div>

            <div class="info-group">
                <label>Email Address</label>
                <p><?= htmlspecialchars($userEmail) ?></p>
            </div>

            <div class="info-group">
                <label>Account Status</label>
                <p><i class="fa-solid fa-circle-check" style="color: #28a745;"></i> Active</p>
            </div>

            <div class="profile-actions">
                <a href="#" class="edit-btn"><i class="fa-solid fa-pen-to-square"></i> Edit Profile</a>
                <a href="logout.php" style="color: #d93025; text-decoration: none; font-weight: bold; padding: 12px;">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>