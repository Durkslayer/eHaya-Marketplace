<?php
require_once __DIR__ . '/includes/config.php';
if (is_admin_logged_in()) {
    redirect('pages/dashboard.php');
}
redirect('pages/login.php');
