<?php
require_once __DIR__ . '/../includes/config.php';
require_user();
$userId = $_SESSION['user_id'];
$purchases = fetch_all(query('SELECT o.*, p.title, p.price, u.name AS seller_name FROM orders o LEFT JOIN products p ON p.id = o.product_id LEFT JOIN users u ON u.id = p.user_id WHERE o.buyer_id = ' . $userId . ' ORDER BY o.created_at DESC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1>Purchase History</h1>
    <p>Track the items you have bought from the marketplace.</p>
</div>
<div class="card table-wrap">
    <?php if (!$purchases): ?>
        <p>You have not purchased anything yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Seller</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($purchases as $purchase): ?>
                    <tr>
                        <td><?php echo sanitize($purchase['title']); ?></td>
                        <td><?php echo sanitize($purchase['seller_name']); ?></td>
                        <td><?php echo format_price($purchase['total']); ?></td>
                        <td><span class="status-badge status-<?php echo sanitize($purchase['status']); ?>"><?php echo sanitize(ucfirst($purchase['status'])); ?></span></td>
                        <td><?php echo sanitize($purchase['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php';
