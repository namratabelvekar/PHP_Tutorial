<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/SessionManager.php';
require_once __DIR__ . '/functions.php';

SessionManager::start();
$conn = db();

$pageTitle = $pageTitle ?? 'Quiz System';
$baseUrl = getBaseUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Quiz System</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo $baseUrl; ?>/" class="logo">Quiz System</a>
            <ul class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo $baseUrl; ?>/dashboard.php">Dashboard</a></li>
                    <li><a href="<?php echo $baseUrl; ?>/logout.php">Logout</a></li>
                <?php elseif (isAdminLoggedIn()): ?>
                    <li><a href="<?php echo $baseUrl; ?>/Admin/dashboard.php">Admin Panel</a></li>
                    <li><a href="<?php echo $baseUrl; ?>/Admin/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $baseUrl; ?>/login.php">Login</a></li>
                    <li><a href="<?php echo $baseUrl; ?>/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="main-content">
        <div class="container">
            <?php getFlash(); ?>
