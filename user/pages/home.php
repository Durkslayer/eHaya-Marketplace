<?php
require_once __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/header.php';

$categories = get_categories();
$productResult = query('SELECT p.*, c.name AS category_name, u.name AS seller_name FROM products p LEFT JOIN categories c ON c.id = p.category_id LEFT JOIN users u ON u.id = p.user_id WHERE p.status = "active" ORDER BY p.created_at DESC LIMIT 8');
$products = fetch_all($productResult);
?>

<div class="home-page">
    <section class="home-search-panel">
        <h1> A marketplace for all entrepreneurs</h1>
        <p class="warehouse-location"><i class="fas fa-location-dot"></i> Collection and delivery</p>
        <form class="home-search-form" method="get" action="marketplace.php">
            <input type="text" name="search" placeholder="Search fashion wears, electronics, home essentials, devices, furniture..." autocomplete="off">
            <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
        </form>
    </section>

    <section class="home-section">
        <h2>Browse by category</h2>
        <div class="home-category-grid">
            <?php foreach ($categories as $category): ?>
                <a class="home-category-tile" href="marketplace.php?category=<?php echo (int)$category['id']; ?>" title="<?php echo sanitize($category['description']); ?>">
                    <span class="category-icon"><i class="fas <?php echo get_category_icon($category['name']); ?>"></i></span>
                    <span class="category-name"><?php echo sanitize($category['name']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <h2>Latest listings</h2>
        <div class="listing-grid">
            <?php foreach ($products as $product): ?>
                <?php
                    $image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . (int)$product['id'] . ' ORDER BY id ASC LIMIT 1'));
                    $imagePath = $image['image_path'] ?? 'uploads/products/bag1.jpg';
                ?>
                <article class="product-card">
                    <a href="product.php?id=<?php echo (int)$product['id']; ?>" style="display: block; text-decoration: none; color: inherit;">
                        <img src="../../<?php echo sanitize($imagePath); ?>" alt="<?php echo sanitize($product['title']); ?>">
                    </a>
                    <div class="product-card-body">
                        <h3><?php echo sanitize($product['title']); ?></h3>
                        <p class="price"><?php echo format_price($product['price']); ?></p>
                        <p class="listing-meta"><?php echo sanitize($product['category_name']); ?> | Seller: <?php echo sanitize($product['seller_name'] ?? 'Unknown'); ?></p>
                        <a class="button button-secondary" href="product.php?id=<?php echo (int)$product['id']; ?>"><i class="fas fa-eye"></i> View listing</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="academic-cta">
        <div>
            <h2>Start selling today</h2>
            <p>List your items and connect with other members in your community</p>
        </div>
        <a class="button cta-button" href="sell-item.php">List an item</a>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php';
