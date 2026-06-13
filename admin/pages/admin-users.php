<?php
require_once __DIR__ . '/../includes/config.php';
require_permission('manage_admins');

$action = $_GET['action'] ?? '';
$error = '';

// Condition to create admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    if (!admin_has_permission($_SESSION['admin_id'], 'create_admins')) {
        flash_message('You do not have permission to create admin accounts.');
        redirect('admin-users.php');
    }

    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = (int)($_POST['role_id'] ?? 0);
    
    if ($name && $email && $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        query("INSERT INTO admins (name, email, password, role_id) 
               VALUES ('" . escape($name) . "', '" . escape($email) . "', '$hashed_password', " . ($role_id > 0 ? $role_id : 'NULL') . ")");
        flash_message('Admin account created successfully.');
        redirect('admin-users.php');
    }
}

// condition to update admin role
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_admin'])) {
    if (!admin_has_permission($_SESSION['admin_id'], 'edit_admins')) {
        flash_message('You do not have permission to edit admin accounts.');
        redirect('admin-users.php');
    }

    $admin_id = (int)$_POST['admin_id'];
    $role_id = (int)($_POST['role_id'] ?? 0);
    
    query("UPDATE admins SET role_id = " . ($role_id > 0 ? $role_id : 'NULL') . " WHERE id = {$admin_id}");
    flash_message('Admin role updated successfully.');
    redirect('admin-users.php');
}

// condition to delete admin
if ($action === 'delete' && isset($_GET['id'])) {
    if (!admin_has_permission($_SESSION['admin_id'], 'delete_admins')) {
        flash_message('You do not have permission to delete admin accounts.');
        redirect('admin-users.php');
    }

    $admin_id = (int)$_GET['id'];
    if ($admin_id === $_SESSION['admin_id']) {
        flash_message('You cannot delete your own admin account.');
        redirect('admin-users.php');
    }

    query("DELETE FROM admins WHERE id = {$admin_id}");
    flash_message('Admin account deleted successfully.');
    redirect('admin-users.php');
}

$current_admin = null;
if ($action === 'edit' && isset($_GET['id'])) {
    if (!admin_has_permission($_SESSION['admin_id'], 'edit_admins')) {
        flash_message('You do not have permission to edit admin accounts.');
        redirect('admin-users.php');
    }
    $result = query("SELECT a.*, r.name as role_name FROM admins a 
                     LEFT JOIN roles r ON a.role_id = r.id 
                     WHERE a.id = " . (int)$_GET['id'] . " LIMIT 1");
    $current_admin = fetch_one($result);
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h1><i class="fas fa-user-tie me-2"></i>Manage Admin Users</h1>
    <p>Create, update, and manage admin accounts and their roles.</p>
</div>

<?php if (!$current_admin): ?>
    <!-- Admin form for creating new accounts -->
    <div class="card">
        <h2>Create New Admin Account</h2>
        <?php if (admin_has_permission($_SESSION['admin_id'], 'create_admins')): ?>
            <form method="post" class="auth-form" style="max-width: none;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                    <select name="role_id">
                        <option value="">Select Role (Optional)</option>
                        <?php foreach (get_all_roles() as $role): ?>
                            <option value="<?php echo $role['id']; ?>"><?php echo sanitize($role['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="create_admin" class="button">Create Admin Account</button>
            </form>
        <?php else: ?>
            <p>You do not have permission to create new admin accounts.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <!-- Admin form for editing -->
    <div class="card">
        <h2>Update Admin: <?php echo sanitize($current_admin['name']); ?></h2>
        <?php if (admin_has_permission($_SESSION['admin_id'], 'edit_admins')): ?>
            <form method="post" class="auth-form" style="max-width: none;">
                <input type="hidden" name="admin_id" value="<?php echo $current_admin['id']; ?>">
                <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                    <div>
                        <label style="font-weight: bold; display: block; margin-bottom: 0.5rem;">Email:</label>
                        <p><?php echo sanitize($current_admin['email']); ?></p>
                    </div>
                    <select name="role_id">
                        <option value="">No Role Assigned</option>
                        <?php foreach (get_all_roles() as $role): ?>
                            <option value="<?php echo $role['id']; ?>" <?php echo $current_admin['role_id'] == $role['id'] ? 'selected' : ''; ?>>
                                <?php echo sanitize($role['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="update_admin" class="button">Update Role</button>
                    <a href="admin-users.php" class="button" style="background: #6c757d;">Cancel</a>
                </div>
            </form>
        <?php else: ?>
            <p>You do not have permission to edit admin accounts.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Card for Admin Users List -->
<div class="card table-wrap">
    <h2>All Admin Accounts</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $admins = fetch_all(query("SELECT a.*, r.name as role_name FROM admins a 
                                       LEFT JOIN roles r ON a.role_id = r.id 
                                       ORDER BY a.created_at DESC"));
            foreach ($admins as $admin): 
            ?>
                <tr>
                    <td><?php echo sanitize($admin['name']); ?></td>
                    <td><?php echo sanitize($admin['email']); ?></td>
                    <td><?php echo sanitize($admin['role_name'] ?? 'No Role'); ?></td>
                    <td><?php echo sanitize($admin['created_at']); ?></td>
                    <td style="display: flex; gap: 1rem;">
                        <?php if (admin_has_permission($_SESSION['admin_id'], 'edit_admins')): ?>
                            <a href="admin-users.php?action=edit&id=<?php echo $admin['id']; ?>" class="action-link"><i class="fas fa-edit"></i> Edit</a>
                        <?php endif; ?>
                        <?php if (admin_has_permission($_SESSION['admin_id'], 'delete_admins') && $admin['id'] !== $_SESSION['admin_id']): ?>
                            <a href="admin-users.php?action=delete&id=<?php echo $admin['id']; ?>" class="action-link" onclick="return confirm('Delete this admin?');"><i class="fas fa-trash"></i> Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
