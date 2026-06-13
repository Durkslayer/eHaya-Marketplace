<?php
require_once __DIR__ . '/../includes/config.php';
// on the login page, if the admin is already logged in, it redirects to the dashboard. If the form is submitted, it checks the credentials against the admins table and starts a session if valid. Otherwise, it shows an error message.
if (is_admin_logged_in()) {
    redirect('dashboard.php');
}
$error = '';
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter both email and password.';
    } else {
        // It verifies admin email and password from the admins table
        $result = query("SELECT a.*, r.name as role_name FROM admins a 
                         LEFT JOIN roles r ON a.role_id = r.id 
                         WHERE a.email = '" . escape($email) . "' LIMIT 1");
        $admin = fetch_one($result);
        if ($admin && password_verify($password, $admin['password'])) {
            // saves admin session data so other pages know the user is logged in
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_role_id'] = $admin['role_id'];
            $_SESSION['admin_role_name'] = $admin['role_name'];
            flash_message('Welcome, ' . $admin['name'] . '.');
            redirect('dashboard.php');
        }
        $error = 'Invalid admin credentials.';
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-card">
    <h2 style="text-align: center; margin: 0 0 16px 0; font-size: 1.1rem;"><i class="fas fa-user-shield me-2"></i>Admin Login</h2>
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form action="login.php" method="post" class="auth-form">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="button">Login</button>
    </form>
    <p style="text-align: center; font-size: 0.85rem; color: #666; margin-top: 12px;">Use setup page to create first admin account</p>
</div>
<?php include __DIR__ . '/../includes/footer.php';
