<?php
require_once __DIR__ . '/../includes/config.php';
require_user();

$userId = (int)$_SESSION['user_id'];
$inboxCount = fetch_one(query('SELECT COUNT(*) AS count FROM messages WHERE to_user_id = ' . $userId))['count'];
$listingCount = fetch_one(query('SELECT COUNT(*) AS count FROM products WHERE user_id = ' . $userId))['count'];
$purchaseCount = fetch_one(query('SELECT COUNT(*) AS count FROM orders WHERE buyer_id = ' . $userId))['count'];
$recentListings = fetch_all(query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.user_id = ' . $userId . ' ORDER BY p.created_at DESC LIMIT 6'));

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
    <p>A simple summary of your messages, listings and purchases.</p>
</div>
<div class="grid-3">
    <div class="card">
        <h2><i class="fas fa-envelope me-2 text-secondary"></i>Messages</h2>
        <p><?php echo (int)$inboxCount; ?> received</p>
    </div>
    <div class="card">
        <h2><i class="fas fa-box-open me-2 text-secondary"></i>Listings</h2>
        <p><?php echo (int)$listingCount; ?> created</p>
    </div>
    <div class="card">
        <h2><i class="fas fa-shopping-cart me-2 text-secondary"></i>Purchases</h2>
        <p><?php echo (int)$purchaseCount; ?> bought</p>
    </div>
</div>
<div class="card">
    <h2><i class="fas fa-list me-2"></i>Your recent listings</h2>
    <?php if (!$recentListings): ?>
        <p>No listings yet. Create your first listing from the Sell Item page.</p>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($recentListings as $product): ?>
                <?php $image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . (int)$product['id'] . ' ORDER BY id ASC LIMIT 1')); ?>
                <div class="product-card card">
                    <img src="../../<?php echo sanitize($image['image_path'] ?? 'uploads/products/bag1.jpg'); ?>" alt="<?php echo sanitize($product['title']); ?>">
                    <h3><?php echo sanitize($product['title']); ?></h3>
                    <p><?php echo format_price($product['price']); ?></p>
                    <a class="button button-secondary" href="product.php?id=<?php echo (int)$product['id']; ?>">View</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php';
