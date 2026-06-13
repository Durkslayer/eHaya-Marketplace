<?php
// This setup script creates the database schema and demo data for the Website.
require_once __DIR__ . '/db.php';

// Prevent mysqli from throwing exceptions during the initial bootstrap connection.
mysqli_report(MYSQLI_REPORT_OFF);

// This connects to MySQL server before the application database exists
$root = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($root->connect_error && DB_USER === 'root' && DB_PASS === '') {
    $fallback = @new mysqli(DB_HOST, DB_USER, 'root', DB_NAME);
    if (!$fallback->connect_error) {
        $root = $fallback;
    }
}

if ($root->connect_error) {
    die(
        '<h1>Unable to connect to MySQL</h1>' .
        '<p>' . htmlspecialchars($root->connect_error, ENT_QUOTES, 'UTF-8') . '</p>' .
        '<p>Please verify your MySQL credentials in <code>database/db.php</code> (DB_USER and DB_PASS).</p>'
    );
}

$root->query('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$root->close();

// It helps load and execute SQL schema from the dump file
$conn = db_connect();
$schema = file_get_contents(__DIR__ . '/schema.sql');
$statements = array_filter(array_map('trim', explode(';', $schema)));

foreach ($statements as $statement) {
    if (str_starts_with($statement, '--')) {
        continue;
    }
    if (!$conn->query($statement)) {
        die('Setup error: ' . $conn->error);
    }
}

// This here creates admin account and some demo content after schema is ready
$adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
$superAdminRole = fetch_one(query("SELECT id FROM roles WHERE name = 'Super Admin'"));
$roleId = $superAdminRole ? $superAdminRole['id'] : null;

query("INSERT IGNORE INTO admins (name, email, password, role_id)
      VALUES ('Platform Admin', 'admin@ehaya.com', '" . escape($adminPassword) . "', " . ($roleId ? $roleId : 'NULL') . ")");

// Ensure default permissions exist so roles will work correctly
query("INSERT IGNORE INTO permissions (name, description) VALUES
  ('manage_roles', 'Create, read, update, delete roles and permissions'),
  ('manage_admins', 'Manage admin accounts'),
  ('view_dashboard', 'View admin dashboard'),
  ('view_users', 'View registered users'),
  ('create_users', 'Create new users'),
  ('edit_users', 'Edit user records'),
  ('delete_users', 'Delete user records'),
  ('manage_users', 'Create, read, update, delete users'),
  ('view_products', 'View product listings'),
  ('edit_products', 'Edit product listings'),
  ('delete_products', 'Delete or remove product listings'),
  ('manage_products', 'Create, read, update, delete products'),
  ('view_categories', 'View categories'),
  ('create_categories', 'Create categories'),
  ('edit_categories', 'Edit categories'),
  ('delete_categories', 'Delete categories'),
  ('manage_categories', 'Create, read, update, delete categories'),
  ('view_roles', 'View roles and permissions'),
  ('create_roles', 'Create new roles'),
  ('edit_roles', 'Edit existing roles'),
  ('delete_roles', 'Delete roles'),
  ('view_admins', 'View admin users'),
  ('create_admins', 'Create admin users'),
  ('edit_admins', 'Edit admin users'),
  ('delete_admins', 'Delete admin users'),
  ('view_reports', 'View analytics and reports')");

query("INSERT IGNORE INTO role_permissions (role_id, permission_id)
      SELECT r.id, p.id FROM roles r, permissions p WHERE r.name = 'Super Admin'");

query("INSERT IGNORE INTO role_permissions (role_id, permission_id)
      SELECT r.id, p.id FROM roles r, permissions p WHERE r.name = 'Admin' 
      AND p.name IN (
          'manage_roles', 'manage_admins', 'view_dashboard',
          'view_users', 'create_users', 'edit_users', 'delete_users', 'manage_users',
          'view_products', 'edit_products', 'delete_products', 'manage_products',
          'view_categories', 'create_categories', 'edit_categories', 'delete_categories', 'manage_categories',
          'view_reports'
      )");

query("INSERT IGNORE INTO role_permissions (role_id, permission_id)
      SELECT r.id, p.id FROM roles r, permissions p WHERE r.name = 'Moderator' 
      AND p.name IN ('view_dashboard', 'view_products', 'edit_products', 'view_reports')");

$categories = [
    ['Electronics', 'Phones, laptops and gaming items'],
    ['Fashion', 'Clothes, shoes and bags'],
    ['Home', 'Furniture and room items'],
    ['Transport', 'Cars, bikes and travel items']
];

foreach ($categories as $category) {
    query("INSERT IGNORE INTO categories (name, description)
          VALUES ('" . escape($category[0]) . "', '" . escape($category[1]) . "')");
}

$userPassword = password_hash('password', PASSWORD_DEFAULT);
$users = [
    ['Thabo Ndlovu', 'thabo@ehaya.com', 'uploads/profiles/p.jpg'],
    ['Ayesha Patel', 'ayesha@ehaya.com', 'uploads/profiles/p.jpg'],
    ['Sipho Khumalo', 'sipho@ehaya.com', 'uploads/profiles/p.jpg']
];

foreach ($users as $user) {
    query("INSERT IGNORE INTO users (name, email, password, avatar)
          VALUES ('" . escape($user[0]) . "', '" . escape($user[1]) . "', '" . escape($userPassword) . "', '" . escape($user[2]) . "')");
}

// Ensure demo users exist
$userPassword = password_hash('password', PASSWORD_DEFAULT);
query("INSERT IGNORE INTO users (id, name, email, password, avatar) VALUES
  (1, 'Thabo Ndlovu', 'thabo@ehaya.com', '" . escape($userPassword) . "', 'uploads/profiles/p.jpg'),
  (2, 'Ayesha Patel', 'ayesha@ehaya.com', '" . escape($userPassword) . "', 'uploads/profiles/p.jpg'),
  (3, 'Sipho Khumalo', 'sipho@ehaya.com', '" . escape($userPassword) . "', 'uploads/profiles/p.jpg')");

// Ensure demo categories exist
query("INSERT IGNORE INTO categories (name, description) VALUES
  ('Electronics', 'Phones, laptops and gaming items'),
  ('Fashion', 'Clothes, shoes and bags'),
  ('Home', 'Furniture and room items'),
  ('Transport', 'Cars, bikes and travel items')");

// Now fetch the data that definitely exists
$firstUser = fetch_one(query("SELECT id FROM users WHERE email = 'thabo@ehaya.com'"));
$secondUser = fetch_one(query("SELECT id FROM users WHERE email = 'ayesha@ehaya.com'"));
$electronics = fetch_one(query("SELECT id FROM categories WHERE name = 'Electronics'"));
$fashion = fetch_one(query("SELECT id FROM categories WHERE name = 'Fashion'"));
$home = fetch_one(query("SELECT id FROM categories WHERE name = 'Home'"));

$products = [
    [$firstUser['id'], $electronics['id'], 'Samsung Galaxy S24', 'Clean phone, works well, includes charger.', 9500, 'uploads/products/Samsung Galaxy S24.jpg'],
    [$secondUser['id'], $fashion['id'], 'Nike Airmax', 'Good condition sneakers. Price is negotiable.', 850, 'uploads/products/Nike Airmax.jpg'],
    [$firstUser['id'], $home['id'], 'Study Table', 'Small table suitable for a student room.', 600, 'uploads/products/table1.jpg']
];

foreach ($products as $product) {
    $exists = fetch_one(query("SELECT id FROM products WHERE title = '" . escape($product[2]) . "'"));
    if (!$exists) {
        query("INSERT INTO products (user_id, category_id, title, description, price)
              VALUES (" . (int)$product[0] . ", " . (int)$product[1] . ", '" . escape($product[2]) . "', '" . escape($product[3]) . "', " . (float)$product[4] . ")");
        $productId = db_connect()->insert_id;
        query("INSERT INTO product_images (product_id, image_path)
              VALUES (" . (int)$productId . ", '" . escape($product[5]) . "')");
    }
}

echo '<h1>eHaya setup complete</h1>';
echo '<p>Database: <strong>' . DB_NAME . '</strong></p>';
echo '<h3>Admin Account</h3>';
echo '<p>Email: <strong>admin@ehaya.com</strong></p>';
echo '<p>Password: <strong>admin123</strong></p>';
echo '<p>Role: <strong>Super Admin</strong> (Full system access)</p>';
echo '<h3>Demo Users</h3>';
echo '<p>thabo@ehaya.com, ayesha@ehaya.com, sipho@ehaya.com / password</p>';
echo '<h3>Default Roles</h3>';
echo '<ul>';
echo '<li><strong>Super Admin</strong> - Full system access</li>';
echo '<li><strong>Admin</strong> - Can manage users and products</li>';
echo '<li><strong>Moderator</strong> - Can manage content and reports</li>';
echo '</ul>';
echo '<h3>Available Pages</h3>';
echo '<p><a href="../user/pages/home.php">Open the website</a> | <a href="../admin/pages/dashboard.php">Admin Panel</a></p>';
