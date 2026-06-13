<?php
require_once __DIR__ . '/../includes/config.php';
require_user();

// only logged-in users can create a new listing
$categories = get_categories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0);

    if (!$title || !$description || $price <= 0 || !$categoryId) {
        // validate the required fields before saving the product
        $error = 'Please add a title, category, description and valid price.';
    } elseif (empty($_FILES['image']['name'])) {
        // products must have at least one image for the marketplace listing
        $error = 'Please upload at least one product image.';
    } else {
        // save the product record first, then save uploaded image file paths
        query("INSERT INTO products (user_id, category_id, title, description, price) VALUES (" . (int)$_SESSION['user_id'] . ", " . (int)$categoryId . ", '" . escape($title) . "', '" . escape($description) . "', " . (float)$price . ")");
        $productId = db_connect()->insert_id;
        $uploadDir = __DIR__ . '/../../uploads/products/';
        $uploadedFiles = [];
        
        if (!is_dir($uploadDir)) {
            if (!@mkdir($uploadDir, 0755, true)) {
                $error = 'Upload directory permission denied. Please contact support.';
                query('DELETE FROM products WHERE id = ' . $productId);
            }
        }
        
        if (!$error) {
            foreach ($_FILES['image']['tmp_name'] as $index => $tmpName) {
                if (!$tmpName) {
                    continue;
                }
                $filename = basename($_FILES['image']['name'][$index]);
                $target = $uploadDir . time() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', $filename);
                if (move_uploaded_file($tmpName, $target)) {
                    $relative = 'uploads/products/' . basename($target);
                    query("INSERT INTO product_images (product_id, image_path) VALUES (" . (int)$productId . ", '" . escape($relative) . "')");
                    $uploadedFiles[] = $relative;
                }
            }
        }

        if (!$uploadedFiles && !$error) {
            // if upload fails, remove the product record so there is no broken listing
            $error = 'Could not save the uploaded images. Please try again.';
            query('DELETE FROM products WHERE id = ' . $productId);
        } else {
            flash_message('Your listing is live.');
            redirect('my-listings.php');
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-plus-circle me-2"></i>Create a new listing</h1>
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form action="sell-item.php" method="post" enctype="multipart/form-data" class="form-grid">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo old('title'); ?>" required>
        <label>Category</label>
        <select name="category_id" required>
            <option value="">Choose category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int)$cat['id']; ?>" <?php echo (int)($_POST['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : ''; ?>><?php echo sanitize($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo old('price'); ?>" required>
        <label>Description</label>
        <textarea name="description" required><?php echo old('description'); ?></textarea>
        <label>Product images</label>
        <input type="file" name="image[]" accept="image/*" multiple required>
        <button class="button button-secondary"><i class="fas fa-upload me-2"></i>Publish listing</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php';
