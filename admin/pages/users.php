<?php
require_once __DIR__ . '/../includes/config.php';
require_permission('view_users');

$error = '';
$currentUser = null;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (!admin_has_permission($_SESSION['admin_id'], 'delete_users')) {
        flash_message('You do not have permission to delete users.');
        redirect('users.php');
    }
    query('DELETE FROM users WHERE id = ' . (int)$_GET['id']);
    flash_message('User deleted successfully.');
    redirect('users.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    require_permission('edit_users');
    $currentUser = fetch_one(query('SELECT * FROM users WHERE id = ' . (int)$_GET['id'] . ' LIMIT 1'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    require_permission('edit_users');
    $userId = (int)($_POST['user_id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');

    if (!$name || !$email) {
        $error = 'Name and email are required.';
    } else {
        query('UPDATE users SET name = "' . escape($name) . '", email = "' . escape($email) . '" WHERE id = ' . $userId);
        flash_message('User updated successfully.');
        redirect('users.php');
    }
}

$users = fetch_all(query('SELECT * FROM users ORDER BY created_at DESC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-users me-2"></i>Manage users</h1>
    <p>Review registered users and manage accounts based on your role permissions.</p>
</div>

<?php if ($error): ?>
    <div class="flash-message"><?php echo sanitize($error); ?></div>
<?php endif; ?>

<?php if ($currentUser): ?>
    <div class="card">
        <h2>Edit user: <?php echo sanitize($currentUser['name']); ?></h2>
        <form action="users.php" method="post" class="form-grid">
            <input type="hidden" name="user_id" value="<?php echo (int)$currentUser['id']; ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo sanitize($currentUser['name']); ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo sanitize($currentUser['email']); ?>" required>
            <button type="submit" name="update_user" class="button button-secondary"><i class="fas fa-save me-2"></i>Update user</button>
        </form>
    </div>
<?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo sanitize($user['name']); ?></td>
                    <td><?php echo sanitize($user['email']); ?></td>
                    <td><?php echo sanitize($user['created_at']); ?></td>
                    <td>
                        <?php if (admin_has_permission($_SESSION['admin_id'], 'edit_users')): ?>
                            <a class="action-link" href="users.php?action=edit&id=<?php echo (int)$user['id']; ?>"><i class="fas fa-edit me-1"></i>Edit</a>
                        <?php endif; ?>
                        <?php if (admin_has_permission($_SESSION['admin_id'], 'delete_users')): ?>
                            <a class="action-link" href="users.php?action=delete&id=<?php echo (int)$user['id']; ?>" onclick="return confirm('Remove this user?');"><i class="fas fa-user-minus me-1"></i>Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php';
