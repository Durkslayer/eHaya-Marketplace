<?php
require_once __DIR__ . '/../includes/config.php';
require_permission('view_products');
if (isset($_GET['action']) && isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    if ($_GET['action'] === 'remove') {
        require_permission('delete_products');
        query('UPDATE products SET status = "removed" WHERE id = ' . $productId);
        flash_message('Listing removed.');
    }
    if ($_GET['action'] === 'restore') {
        require_permission('edit_products');
        query('UPDATE products SET status = "active" WHERE id = ' . $productId);
        flash_message('Listing restored.');
    }
    redirect('listsings.php');
}
$products = fetch_all(query('SELECT p.*, u.name AS seller_name, c.name AS category_name FROM products p LEFT JOIN users u ON u.id = p.user_id LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-box-open me-2"></i>Manage listings</h1>
    <p>Remove inappropriate products or restore them for the marketplace.</p>
</div>
<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Seller</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo sanitize($product['title']); ?></td>
                    <td><?php echo sanitize($product['seller_name']); ?></td>
                    <td><?php echo sanitize($product['category_name']); ?></td>
                    <td><?php echo format_price($product['price']); ?></td>
                    <td><span class="status-badge status-<?php echo sanitize($product['status']); ?>"><?php echo sanitize(ucfirst($product['status'])); ?></span></td>
                    <td>
                        <?php if ($product['status'] !== 'removed' && admin_has_permission($_SESSION['admin_id'], 'delete_products')): ?>
                            <a class="action-link" href="listsings.php?action=remove&id=<?php echo (int)$product['id']; ?>" onclick="return confirm('Remove this product?');"><i class="fas fa-trash-alt me-1"></i>Remove</a>
                        <?php endif; ?>
                        <?php if ($product['status'] === 'removed' && admin_has_permission($_SESSION['admin_id'], 'edit_products')): ?>
                            <a class="action-link" href="listsings.php?action=restore&id=<?php echo (int)$product['id']; ?>"><i class="fas fa-undo me-1"></i>Restore</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php';
