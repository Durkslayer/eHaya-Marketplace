<?php
require_once __DIR__ . '/../includes/config.php';

$userId = isset($_GET['user']) ? (int)$_GET['user'] : (int)($_SESSION['user_id'] ?? 0);
if (!$userId) {
    redirect('login.php');
}

$profileUser = fetch_one(query('SELECT * FROM users WHERE id = ' . $userId . ' LIMIT 1'));
if (!$profileUser) {
    redirect('home.php');
}

$activeListings = fetch_all(query(
    'SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.user_id = ' . $userId . ' AND p.status = "active"
     ORDER BY p.created_at DESC'
));

include __DIR__ . '/../includes/header.php';
?>
<div class="profile-grid">
    <div class="card profile-summary">
        <?php $avatar = $profileUser['avatar'] ?: 'uploads/profiles/p.jpg'; ?>
        <img src="../../<?php echo sanitize($avatar); ?>" alt="<?php echo sanitize($profileUser['name']); ?>" class="profile-avatar">
        <h1><?php echo sanitize($profileUser['name']); ?></h1>
        <p><strong>Email:</strong> <?php echo sanitize($profileUser['email']); ?></p>
        <p><strong>Joined:</strong> <?php echo sanitize($profileUser['created_at']); ?></p>
        <?php if (is_user_logged_in() && $userId !== (int)$_SESSION['user_id']): ?>
            <a class="button button-secondary" href="message.php?to=<?php echo $userId; ?>">Message this seller</a>
        <?php endif; ?>
    </div>
    <div class="card">
        <h2>Active listings</h2>
        <?php if (!$activeListings): ?>
            <p>No active listings yet.</p>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($activeListings as $product): ?>
                    <?php $image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . (int)$product['id'] . ' ORDER BY id ASC LIMIT 1')); ?>
                    <div class="product-card card">
                        <img src="../../<?php echo sanitize($image['image_path'] ?? 'uploads/products/bag1.jpg'); ?>" alt="<?php echo sanitize($product['title']); ?>">
                        <h3><?php echo sanitize($product['title']); ?></h3>
                        <p><?php echo format_price($product['price']); ?></p>
                        <a class="button button-secondary" href="product.php?id=<?php echo (int)$product['id']; ?>">View listing</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php';
