<?php
require_once __DIR__ . '/config.php';
$user = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eHaya Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?php $cssPath = __DIR__ . '/../css/styles.css';
    $cssVersion = file_exists($cssPath) ? filemtime($cssPath) : time(); ?>
    <link rel="stylesheet" href="../css/styles.css?v=<?php echo $cssVersion; ?>">
</head>
<body>
<header class="site-header">
    <div class="container d-flex align-items-center justify-content-between gap-1">
        <a class="brand d-flex align-items-center" href="home.php">
            <img src="../assets/logo/login5.PNG" alt="eHaya logo" class="logo">
        </a>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>
        <nav class="nav align-items-center site-nav" aria-label="Primary navigation">
            <?php if ($user['id']): ?>
                <a class="nav-link" href="marketplace.php" aria-label="Marketplace"><i class="fas fa-store"></i>Market</a>
                <a class="nav-link" href="my-purchases.php" aria-label="My purchases"><i class="fas fa-shopping-bag"></i>My Purchases</a>
            <?php endif; ?>
        </nav>
        <nav class="desktop-actions" aria-label="Marketplace actions">
            <a class="desktop-action-link" href="message.php"><i class="fas fa-comments"></i>Chat</a>
            <a class="desktop-action-link" href="sell-item.php"><i class="fas fa-upload"></i>Sell</a>
            <a class="desktop-action-link" href="about.php"><i class="fas fa-info-circle"></i>About</a>
            <?php if ($user['id']): ?>
                <a class="desktop-action-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
                <a class="desktop-action-link" href="my-listings.php"><i class="fas fa-list"></i>Listings</a>
                <a class="desktop-action-link" href="profile.php"><i class="fas fa-user"></i>Profile</a>
                <a class="desktop-action-link" href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a class="desktop-action-link" href="login.php"><i class="fas fa-sign-in-alt"></i></a>
                <a class="desktop-action-link" href="register.php"><i class="fas fa-user-plus"></i></a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-overlay" id="sidebarOverlay" hidden></div>
        <nav class="sidebar-menu" id="sidebarMenu" aria-label="Secondary navigation" hidden>
            <button class="sidebar-close" type="button" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
            <a class="sidebar-link" href="marketplace.php"><i class="fas fa-store me-2"></i>Marketplace</a>
            <a class="sidebar-link" href="sell-item.php"><i class="fas fa-upload me-2"></i>Sell</a>
            <a class="sidebar-link" href="about.php"><i class="fas fa-info-circle me-2"></i>About</a>
            <?php if ($user['id']): ?>
                <a class="sidebar-link" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                <a class="sidebar-link" href="my-listings.php"><i class="fas fa-list me-2"></i>My Listings</a>
                <a class="sidebar-link" href="my-purchases.php"><i class="fas fa-shopping-bag me-2"></i>My Purchases</a>
                <a class="sidebar-link" href="message.php"><i class="fas fa-envelope me-2"></i>Chat</a>
                <a class="sidebar-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
                <a class="sidebar-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            <?php else: ?>
                <a class="sidebar-link" href="login.php"><i class="fas fa-sign-in-alt me-2"></i>Login</a>
                <a class="sidebar-link" href="register.php"><i class="fas fa-user-plus me-2"></i>Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="flash-message"><?php echo sanitize($flash); ?></div>
    <?php endif; ?>
