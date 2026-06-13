<?php
require_once __DIR__ . '/../includes/config.php';

if (is_user_logged_in()) {
    redirect('home.php');
}

$error = '';
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $exists = query("SELECT id FROM users WHERE email = '" . escape($email) . "' LIMIT 1");
        if (fetch_one($exists)) {
            $error = 'A user already exists with that email.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            query("INSERT INTO users (name, email, password, avatar) VALUES ('" . escape($name) . "', '" . escape($email) . "', '" . escape($hash) . "', 'uploads/profiles/p.jpg')");
            flash_message('Registration successful. Please log in.');
            redirect('login.php');
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="auth-card-long">
    <img src="../assets/logo/login3.png" alt="eHaya logo" class="auth-card-logo">
    <h2 style="text-align: center; margin: 0 0 16px 0; font-size: 1.1rem;">Create Account</h2>
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form action="register.php" method="post" class="auth-form">
        <input type="text" name="name" value="<?php echo old('name'); ?>" placeholder="Full Name" required>
        <input type="email" name="email" value="<?php echo old('email'); ?>" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <button type="submit" class="button">Register</button>
        <div class="auth-links">
            <a href="login.php">Already have an account? Log in</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php';
