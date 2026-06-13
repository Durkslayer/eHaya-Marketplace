<?php
require_once __DIR__ . '/../includes/config.php';
require_user();
$userId = $_SESSION['user_id'];
$productResult = query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.user_id = ' . $userId . ' ORDER BY p.created_at DESC');
$products = fetch_all($productResult);
$sales = fetch_all(query('SELECT o.*, p.title, p.price, u.name AS buyer_name FROM orders o LEFT JOIN products p ON p.id = o.product_id LEFT JOIN users u ON u.id = o.buyer_id WHERE p.user_id = ' . $userId . ' ORDER BY o.created_at DESC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-clipboard-list me-2"></i>My Listings</h1>
    <p>Manage your active listings and view your sales history.</p>
</div>
<div class="card table-wrap">
    <h2>Active listings</h2>
    <?php if (!$products): ?>
        <p>You have not created any listings yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Manage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo sanitize($product['title']); ?></td>
                        <td><?php echo sanitize($product['category_name']); ?></td>
                        <td><?php echo format_price($product['price']); ?></td>
                        <td><span class="status-badge status-<?php echo sanitize($product['status']); ?>"><?php echo sanitize(ucfirst($product['status'])); ?></span></td>
                        <td><a class="action-link" href="product.php?id=<?php echo (int)$product['id']; ?>"><i class="fas fa-eye me-1"></i>View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<div class="card table-wrap">
    <h2>Sales history</h2>
    <?php if (!$sales): ?>
        <p>No products have been sold yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Buyer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><?php echo sanitize($sale['title']); ?></td>
                        <td><?php echo sanitize($sale['buyer_name']); ?></td>
                        <td><?php echo format_price($sale['total']); ?></td>
                        <td><span class="status-badge status-<?php echo sanitize($sale['status']); ?>"><?php echo sanitize(ucfirst($sale['status'])); ?></span></td>
                        <td><?php echo sanitize($sale['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php';
