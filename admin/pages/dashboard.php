<?php
require_once __DIR__ . '/../includes/config.php';
// this admin dashboard page is protected by require_admin() which checks for an active admin session. It then loads some basic stats about the marketplace and top categories to show on the dashboard, but you can customize it to show more insights or charts as needed.
require_admin();

// the dashboard shows some basic stats about the marketplace and top categories, but you can customize it to show more insights or charts as needed
$userCount = fetch_one(query('SELECT COUNT(*) AS count FROM users'))['count'];
$productCount = fetch_one(query('SELECT COUNT(*) AS count FROM products'))['count'];
$orderCount = fetch_one(query('SELECT COUNT(*) AS count FROM orders'))['count'];
$messageCount = fetch_one(query('SELECT COUNT(*) AS count FROM messages'))['count'];
$topCategories = fetch_all(query(
    'SELECT c.name, COUNT(p.id) AS total
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id
     ORDER BY total DESC'
));
// top categories query shows how many listings are in each category

include __DIR__ . '/../includes/header.php';
?>
<div class="grid-3">
    <div class="overview-card card">
        <h2><i class="fas fa-users me-2 text-secondary"></i>Users</h2>
        <p><?php echo (int)$userCount; ?> registered</p>
    </div>
    <div class="overview-card card">
        <h2><i class="fas fa-box-open me-2 text-secondary"></i>Products</h2>
        <p><?php echo (int)$productCount; ?> listings</p>
    </div>
    <div class="overview-card card">
        <h2><i class="fas fa-shopping-cart me-2 text-secondary"></i>Orders</h2>
        <p><?php echo (int)$orderCount; ?> purchases</p>
    </div>
    <div class="overview-card card">
        <h2><i class="fas fa-envelope me-2 text-secondary"></i>Messages</h2>
        <p><?php echo (int)$messageCount; ?> sent</p>
    </div>
</div>
<div class="card table-wrap">
    <h2>Categories</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Listings</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topCategories as $category): ?>
                <tr>
                    <td><?php echo sanitize($category['name']); ?></td>
                    <td><?php echo (int)$category['total']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php';
