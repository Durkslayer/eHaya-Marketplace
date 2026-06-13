<?php
require_once __DIR__ . '/../includes/config.php';
require_permission('manage_roles');

$action = $_GET['action'] ?? '';
$message = '';

// This section handles the creation of a new role. It checks if the form is submitted with the 'create_role' action, validates the input, and inserts a new record into the roles table. If successful, it flashes a success message and redirects back to the roles page. If the role name is missing, it sets an error message to be displayed.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_role'])) {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if ($name) {
        query("INSERT INTO roles (name, description) VALUES ('" . escape($name) . "', '" . escape($description) . "')");
        flash_message('Role created successfully.');
        redirect('roles.php');
    } else {
        $message = 'Role name is required.';
    }
}

// this section handles updating an existing role. It checks if the form is submitted with the 'update_role' action, validates the input, and updates the corresponding record in the roles table based on the provided role ID. If successful, it flashes a success message and redirects back to the roles page. If the role name is missing, it sets an error message to be displayed.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $role_id = (int)$_POST['role_id'];
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if ($name) {
        query("UPDATE roles SET name = '" . escape($name) . "', description = '" . escape($description) . "' WHERE id = {$role_id}");
        flash_message('Role updated successfully.');
        redirect('roles.php');
    } else {
        $message = 'Role name is required.';
    }
}

// Delete role action. It checks if the 'delete' action is requested with a valid role ID, and if so, it deletes the corresponding record from the roles table. After deletion, it flashes a success message and redirects back to the roles page.
if ($action === 'delete' && isset($_GET['id'])) {
    $role_id = (int)$_GET['id'];
    query("DELETE FROM roles WHERE id = {$role_id}");
    flash_message('Role deleted successfully.');
    redirect('roles.php');
}

// Updates role permissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_permissions'])) {
    $role_id = (int)$_POST['role_id'];
    $permissions = $_POST['permissions'] ?? [];
    
    // Deletes existing permissions
    query("DELETE FROM role_permissions WHERE role_id = {$role_id}");
    
    // Inserts new permissions
    foreach ($permissions as $permission_id) {
        query("INSERT INTO role_permissions (role_id, permission_id) VALUES ({$role_id}, " . (int)$permission_id . ")");
    }
    
    flash_message('Role permissions updated successfully.');
    redirect('roles.php');
}

$current_role = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $current_role = get_role_by_id((int)$_GET['id']);
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h1><i class="fas fa-shield-alt me-2"></i>Manage Roles</h1>
    <p>Create, update, and manage user roles and their permissions.</p>
</div>

<?php if ($message): ?>
    <div class="flash-message" style="background: #f8d7da; color: #721c24;"><?php echo sanitize($message); ?></div>
<?php endif; ?>

<?php if (!$current_role): ?>

    <div class="card">
        <h2>Create New Role</h2>
        <form method="post" class="auth-form" style="max-width: none;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <input type="text" name="name" placeholder="Role Name" required>
                <input type="text" name="description" placeholder="Description">
            </div>
            <button type="submit" name="create_role" class="button">Create Role</button>
        </form>
    </div>
<?php endif; ?>

<?php if ($current_role): ?>

    <div class="card">
        <h2>Edit Role: <?php echo sanitize($current_role['name']); ?></h2>
        <form method="post" class="auth-form" style="max-width: none;">
            <input type="hidden" name="role_id" value="<?php echo $current_role['id']; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <input type="text" name="name" value="<?php echo sanitize($current_role['name']); ?>" placeholder="Role Name" required>
                <input type="text" name="description" value="<?php echo sanitize($current_role['description'] ?? ''); ?>" placeholder="Description">
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" name="update_role" class="button">Update Role</button>
                <a href="roles.php" class="button" style="background: #6c757d;">Cancel</a>
            </div>
        </form>
    </div>

    <!-- Card to manage Permissions -->
    <div class="card">
        <h2>Permissions for <?php echo sanitize($current_role['name']); ?></h2>
        <form method="post" class="auth-form" style="max-width: none;">
            <input type="hidden" name="role_id" value="<?php echo $current_role['id']; ?>">
            
            <?php 
            $all_permissions = get_all_permissions();
            $role_permissions = get_role_permissions($current_role['id']);
            $role_permission_ids = array_map(function($p) { return $p['id']; }, $role_permissions);
            ?>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <?php foreach ($all_permissions as $perm): ?>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="permissions[]" value="<?php echo $perm['id']; ?>" 
                            <?php echo in_array($perm['id'], $role_permission_ids) ? 'checked' : ''; ?>>
                        <strong><?php echo sanitize($perm['name']); ?></strong><br>
                        <small style="color: #666; margin-left: 1.5rem;"><?php echo sanitize($perm['description']); ?></small>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <button type="submit" name="update_permissions" class="button">Update Permissions</button>
        </form>
    </div>
<?php endif; ?>

<!-- Card to demonstrate Roles List -->
<div class="card table-wrap">
    <h2>All Roles</h2>
    <table>
        <thead>
            <tr>
                <th>Role Name</th>
                <th>Description</th>
                <th>Permissions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $roles = get_all_roles();
            foreach ($roles as $role): 
                $role_perms = get_role_permissions($role['id']);
            ?>
                <tr>
                    <td><strong><?php echo sanitize($role['name']); ?></strong></td>
                    <td><?php echo sanitize($role['description'] ?? ''); ?></td>
                    <td><?php echo count($role_perms); ?> permission(s)</td>
                    <td style="display: flex; gap: 1rem;">
                        <a href="roles.php?action=edit&id=<?php echo $role['id']; ?>" class="action-link"><i class="fas fa-edit"></i> Edit</a>
                        <a href="roles.php?action=delete&id=<?php echo $role['id']; ?>" class="action-link" onclick="return confirm('Delete this role?');"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
