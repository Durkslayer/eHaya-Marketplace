<?php
// Admin helper functions for the eHaya backend.
// These are used by admin pages to check login status and permissions.
require_once __DIR__ . '/../../database/db.php';

function is_admin_logged_in() {
    // returns true if an admin session is active
    return !empty($_SESSION['admin_id']);
}

function require_admin() {
    //  It forces admin login before showing protected pages
    if (!is_admin_logged_in()) {
        flash_message('Please log in as admin to continue.');
        redirect('login.php');
    }
}

function current_admin() {
    // loads the currently logged-in admin details for the header or permissions
    $admin_id = $_SESSION['admin_id'] ?? null;
    if (!$admin_id) return null;
    
    $result = query("SELECT a.id, a.name, a.email, a.role_id, r.name as role_name 
                     FROM admins a 
                     LEFT JOIN roles r ON a.role_id = r.id 
                     WHERE a.id = {$admin_id} LIMIT 1");
    return fetch_one($result);
}

function get_admin_role($admin_id) {
    // This here gets the role assigned to a given admin account
    $result = query("SELECT r.* FROM roles r 
                     JOIN admins a ON a.role_id = r.id 
                     WHERE a.id = {$admin_id} LIMIT 1");
    return fetch_one($result);
}

function admin_has_permission($admin_id, $permission_name) {
    // check whether the admin's role includes this permission
    $result = query("SELECT COUNT(*) as count FROM role_permissions rp
                     JOIN permissions p ON rp.permission_id = p.id
                     JOIN admins a ON a.role_id = rp.role_id
                     WHERE a.id = {$admin_id} AND p.name = '" . escape($permission_name) . "'");
    $data = fetch_one($result);
    return $data['count'] > 0;
}

function admin_has_role($admin_id, $role_name) {
    // checks if the admin belongs to a specific role name
    $result = query("SELECT COUNT(*) as count FROM admins a
                     JOIN roles r ON a.role_id = r.id
                     WHERE a.id = {$admin_id} AND r.name = '" . escape($role_name) . "'");
    $data = fetch_one($result);
    return $data['count'] > 0;
}

function require_permission($permission_name) {
    // It requires admin login and specific permission before showing the page
    require_admin();
    $admin_id = $_SESSION['admin_id'];
    if (!admin_has_permission($admin_id, $permission_name)) {
        flash_message('You do not have permission to access this page.');
        redirect('dashboard.php');
    }
}

function get_all_roles() {
    return fetch_all(query("SELECT * FROM roles ORDER BY name ASC"));
}

function get_role_by_id($role_id) {
    $result = query("SELECT * FROM roles WHERE id = {$role_id} LIMIT 1");
    return fetch_one($result);
}

function get_all_permissions() {
    return fetch_all(query("SELECT * FROM permissions ORDER BY name ASC"));
}

function get_role_permissions($role_id) {
    return fetch_all(query("SELECT p.* FROM permissions p
                           JOIN role_permissions rp ON rp.permission_id = p.id
                           WHERE rp.role_id = {$role_id}"));
}

function get_flash() {
    return flash_message();
}
