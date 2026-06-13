<?php
require_once __DIR__ . '/../includes/config.php';

$search = sanitize($_GET['search'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$where = ['p.status = "active"'];
if ($search) {
    $where[] = "(p.title LIKE '%" . escape($search) . "%' OR p.description LIKE '%" . escape($search) . "%')";
}
if ($category) {
    $where[] = 'p.category_id = ' . $category;
}
$whereSql = implode(' AND ', $where);
$products = fetch_all(query("SELECT p.*, c.name AS category_name, u.name AS seller_name FROM products p LEFT JOIN categories c ON c.id = p.category_id LEFT JOIN users u ON u.id = p.user_id WHERE $whereSql ORDER BY p.created_at DESC"));
$categories = get_categories();
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-store me-2"></i>Marketplace</h1>
    <p>Search through available listings.</p>
</div>
<div class="card">
    <form method="get" class="form-grid">
        <label>Search items</label>
        <input type="text" name="search" value="<?php echo sanitize($search); ?>" placeholder="Search for clothes, devices, furniture...">
        <label>Category</label>
        <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int)$cat['id']; ?>" <?php echo $category === (int)$cat['id'] ? 'selected' : ''; ?>><?php echo sanitize($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button button-secondary"><i class="fas fa-search me-2"></i>Search</button>
    </form>
</div>
<div class="card">
    <h2>Found <?php echo count($products); ?> listing<?php echo count($products) === 1 ? '' : 's'; ?></h2>
    <?php if (count($products) === 0): ?>
        <p>No items match your search. Try another keyword or category.</p>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($products as $product): ?>
                <?php
                    $image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . (int)$product['id'] . ' ORDER BY id ASC LIMIT 1'));
                    $imagePath = $image['image_path'] ?? 'uploads/products/bag1.jpg';
                ?>
                <div class="product-card card">
                    <img src="../../<?php echo sanitize($imagePath); ?>" alt="<?php echo sanitize($product['title']); ?>">
                    <h3><?php echo sanitize($product['title']); ?></h3>
                    <p class="price"><?php echo format_price($product['price']); ?></p>
                    <p><?php echo sanitize($product['category_name']); ?> | Seller: <?php echo sanitize($product['seller_name']); ?></p>
                    <a class="button button-secondary" href="product.php?id=<?php echo (int)$product['id']; ?>"><i class="fas fa-eye me-1"></i>View listing</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php';
