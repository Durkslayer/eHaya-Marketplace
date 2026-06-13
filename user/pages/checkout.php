<?php
require_once __DIR__ . '/../includes/config.php';
require_user();

$productId = (int)($_GET['id'] ?? 0);
if (!$productId) {
    redirect('marketplace.php');
}

$product = fetch_one(query(
    'SELECT p.*, u.name AS seller_name, u.id AS seller_id
     FROM products p
     LEFT JOIN users u ON u.id = p.user_id
     WHERE p.id = ' . $productId . ' LIMIT 1'
));

if (!$product || $product['status'] !== 'active') {
    flash_message('This product is not available.');
    redirect('marketplace.php');
}

if ((int)$product['seller_id'] === (int)$_SESSION['user_id']) {
    flash_message('You cannot buy your own product.');
    redirect('product.php?id=' . $productId);
}

$image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . $productId . ' ORDER BY id ASC LIMIT 1'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    query('INSERT INTO orders (product_id, buyer_id, total, status)
          VALUES (' . $productId . ', ' . (int)$_SESSION['user_id'] . ', ' . (float)$product['price'] . ', "paid")');
    query('UPDATE products SET status = "sold" WHERE id = ' . $productId);
    flash_message('Purchase complete. The seller can now arrange collection with you.');
    redirect('my-purchases.php');
}
include __DIR__ . '/../includes/header.php';
?>

<div class="card product-detail">
    <div>
        <img src="../../<?php echo sanitize($image['image_path'] ?? 'uploads/products/bag1.jpg'); ?>" alt="<?php echo sanitize($product['title']); ?>">
    </div>
    <div>
        <h1>Buy Item</h1>
        <h2><?php echo sanitize($product['title']); ?></h2>
        <p><strong>Seller:</strong> <?php echo sanitize($product['seller_name']); ?></p>
        <p class="price"><?php echo format_price($product['price']); ?></p>
        <form method="post" class="form-grid">
            <p>This school demo records the sale and marks the item as sold.</p>
            <button class="button button-secondary"><i class="fas fa-check me-2"></i>Confirm purchase</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php';
