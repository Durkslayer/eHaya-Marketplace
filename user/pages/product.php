<?php
require_once __DIR__ . '/../includes/config.php';

$productId = (int)($_GET['id'] ?? 0);
if (!$productId) {
    redirect('marketplace.php');
}

$product = fetch_one(query(
    'SELECT p.*, c.name AS category_name, u.name AS seller_name, u.id AS seller_id
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     LEFT JOIN users u ON u.id = p.user_id
     WHERE p.id = ' . $productId . ' LIMIT 1'
));

if (!$product) {
    redirect('marketplace.php');
}

$images = fetch_all(query('SELECT image_path FROM product_images WHERE product_id = ' . $productId . ' ORDER BY id ASC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card product-detail">
    <div>
        <img src="../../<?php echo sanitize($images[0]['image_path'] ?? 'uploads/products/bag1.jpg'); ?>" alt="<?php echo sanitize($product['title']); ?>">
    </div>
    <div>
        <h1><?php echo sanitize($product['title']); ?></h1>
        <p class="price"><?php echo format_price($product['price']); ?></p>
        <p><strong>Category:</strong> <?php echo sanitize($product['category_name']); ?></p>
        <p><strong>Seller:</strong> <a href="profile.php?user=<?php echo (int)$product['seller_id']; ?>"><?php echo sanitize($product['seller_name']); ?></a></p>
        <p><?php echo nl2br(sanitize($product['description'])); ?></p>
        <div class="button-row">
            <?php if ($product['status'] === 'active'): ?>
                <a class="button button-secondary" href="checkout.php?id=<?php echo $productId; ?>"><i class="fas fa-shopping-cart me-1"></i>Buy item</a>
            <?php else: ?>
                <span class="status-badge status-<?php echo sanitize($product['status']); ?>"><?php echo sanitize(ucfirst($product['status'])); ?></span>
            <?php endif; ?>
            <?php if (is_user_logged_in() && (int)$product['seller_id'] !== (int)$_SESSION['user_id']): ?>
                <a class="button" href="message.php?to=<?php echo (int)$product['seller_id']; ?>"><i class="fas fa-envelope me-1"></i>Message seller</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php';
