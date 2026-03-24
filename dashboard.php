<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$username  = htmlspecialchars($_SESSION['username']);
$email     = htmlspecialchars($_SESSION['email']);
$initial   = strtoupper(mb_substr($username, 0, 1));
$joined    = date("F j, Y");
$id        = (int) $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – UserSystem</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { align-items: flex-start; padding-top: 60px; padding-bottom: 60px; }
    </style>
</head>
<body>
    <div class="card dashboard-card">

        <!-- Header -->
        <div class="dashboard-header">
            <div class="avatar"><?= $initial ?></div>
            <div class="user-info">
                <h2><?= $username ?> <span class="badge">Active</span></h2>
                <p><?= $email ?></p>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Stats -->
        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-icon">👤</div>
                <div class="stat-label">Username</div>
                <div class="stat-value"><?= $username ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon">✉️</div>
                <div class="stat-label">Email</div>
                <div class="stat-value"><?= $email ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon">🆔</div>
                <div class="stat-label">User ID</div>
                <div class="stat-value">#<?= $id ?></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon">📅</div>
                <div class="stat-label">Session Date</div>
                <div class="stat-value"><?= $joined ?></div>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Welcome message -->
        <p style="color:var(--text-secondary); font-size:0.9rem; line-height:1.6; margin-bottom: 22px;">
            👋 Welcome back, <strong style="color:var(--text-primary)"><?= $username ?></strong>!
            Your session is active and secure. You can sign out at any time using the button below.
        </p>

        <!-- Logout -->
        <a href="logout.php" class="btn-outline">
            <span>🚪</span> Sign Out
        </a>
    </div>
</body>
</html>
