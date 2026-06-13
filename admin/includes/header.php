<?php
require_once __DIR__ . '/config.php';
$admin = current_admin();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eHaya Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-z0F6q0ZlqiiE4q1uGjOMW6FXq2wD0zDEpFflg8oHr5BtdBJn9Ydq3a9mFQNFc5aa" crossorigin="anonymous">
    <?php $adminCssPath = __DIR__ . '/../css/styles.css';
    $adminCssVersion = file_exists($adminCssPath) ? filemtime($adminCssPath) : time(); ?>
    <link rel="stylesheet" href="../css/styles.css?v=<?php echo $adminCssVersion; ?>">
</head>
<body>
<header class="admin-header">
    <div class="container d-flex align-items-right justify-content-between gap-1">
        <a class="brand d-flex align-items-right" href="dashboard.php">
            <img src="../assets/logo/login5.png" alt="eHaya logo" class="logo">
        </a>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>
        <nav class="nav align-items-right site-nav" aria-label="Primary navigation">
            <a class="nav-link" href="dashboard.php" title="Dashboard"><i class="fas fa-tachometer-alt"></i></a>
            <a class="nav-link" href="users.php" title="Users"><i class="fas fa-users"></i></a>
            <a class="nav-link" href="listsings.php" title="Products"><i class="fas fa-box"></i></a>
            <a class="nav-link" href="categories.php" title="Categories"><i class="fas fa-tags"></i></a>
            <?php if ($admin && admin_has_permission($admin['id'], 'manage_roles')): ?>
                <a class="nav-link" href="roles.php" title="Roles"><i class="fas fa-shield-alt"></i></a>
            <?php endif; ?>
            <?php if ($admin && admin_has_permission($admin['id'], 'manage_admins')): ?>
                <a class="nav-link" href="admin-users.php" title="Admin Users"><i class="fas fa-user-tie"></i></a>
            <?php endif; ?>
            <a class="nav-link" href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
        </nav>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <nav class="sidebar-menu" id="sidebarMenu" aria-label="Secondary navigation">
            <button class="sidebar-close" type="button" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
            <a class="sidebar-link" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a class="sidebar-link" href="users.php"><i class="fas fa-users me-2"></i>Users</a>
            <a class="sidebar-link" href="listsings.php"><i class="fas fa-box me-2"></i>Products</a>
            <a class="sidebar-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
            <?php if ($admin && admin_has_permission($admin['id'], 'manage_roles')): ?>
                <a class="sidebar-link" href="roles.php"><i class="fas fa-shield-alt me-2"></i>Manage Roles</a>
            <?php endif; ?>
            <?php if ($admin && admin_has_permission($admin['id'], 'manage_admins')): ?>
                <a class="sidebar-link" href="admin-users.php"><i class="fas fa-user-tie me-2"></i>Admin Users</a>
            <?php endif; ?>
            <a class="sidebar-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="flash-message"><?php echo sanitize($flash); ?></div>
    <?php endif; ?>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NJTW9z8xZLnFbMv7kbAap5twTIQg" crossorigin="anonymous"></script>

<script>

  // Initializes the mobile menu toggle behavior
document.addEventListener('DOMContentLoaded', function() {
  const menuToggle = document.querySelector('.menu-toggle');
  const sidebarMenu = document.querySelector('.sidebar-menu');
  const sidebarOverlay = document.querySelector('.sidebar-overlay');
  const sidebarClose = document.querySelector('.sidebar-close');

  // when the menu toggle button is clicked, it toggles the visibility of the sidebar menu and overlay, and updates the aria-expanded attribute for accessibility.
  if (menuToggle) {
    menuToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      sidebarMenu?.classList.toggle('show');
      sidebarOverlay?.classList.toggle('show');
      menuToggle.setAttribute('aria-expanded', 
        menuToggle.getAttribute('aria-expanded') === 'false' ? 'true' : 'false');
    });
  }

  // when the overlay is clicked, it closes the sidebar menu and hides the overlay, ensuring that clicking outside the menu will close it.
  if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', function() {
      sidebarMenu?.classList.remove('show');
      sidebarOverlay?.classList.remove('show');
      menuToggle?.setAttribute('aria-expanded', 'false');
    });
  }

  // when the close button is clicked, it closes the sidebar menu and hides the overlay
  if (sidebarClose) {
    sidebarClose.addEventListener('click', function() {
      sidebarMenu?.classList.remove('show');
      sidebarOverlay?.classList.remove('show');
      menuToggle?.setAttribute('aria-expanded', 'false');
    });
  }

  // when clicking on a link, it closes the sidebar menu and hides the overlay
  const sidebarLinks = document.querySelectorAll('.sidebar-link');
  sidebarLinks.forEach(link => {
    link.addEventListener('click', function() {
      sidebarMenu?.classList.remove('show');
      sidebarOverlay?.classList.remove('show');
      menuToggle?.setAttribute('aria-expanded', 'false');
    });
  });

  // It Set active link based on current page
  const currentPage = window.location.pathname.split('/').pop() || 'dashboard.php';
  sidebarLinks.forEach(link => {
    const href = link.getAttribute('href').split('/').pop();
    if (href === currentPage) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });
});
</script>
