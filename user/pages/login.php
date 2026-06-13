<?php
require_once __DIR__ . '/../includes/config.php';

if (is_user_logged_in()) {
    redirect('home.php');
}

$error = '';
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please provide both email and password.';
    } else {
        $result = query("SELECT * FROM users WHERE email = '" . escape($email) . "' LIMIT 1");
        $user = fetch_one($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_avatar'] = $user['avatar'] ?: 'uploads/profiles/p.jpg';

            flash_message('Welcome back, ' . $user['name'] . '!');
            redirect('home.php');
        }

        $error = 'Invalid email or password.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="auth-card">
    <img src="../assets/logo/login5.png" alt="eHaya logo" class="auth-card-logo">
    <h2 style="text-align: center; margin: 0 0 16px 0; font-size: 1.0rem;">Log In</h2>
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form action="login.php" method="post" class="auth-form">
        <input type="email" name="email" value="<?php echo old('email'); ?>" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="button">Log In</button>
        <div class="auth-links">
            <a href="#">Forgot Password?</a>
            <a href="register.php">Create Account</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php';
