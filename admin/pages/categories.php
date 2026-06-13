<?php
require_once __DIR__ . '/../includes/config.php';
require_permission('view_categories');

$error = '';
$currentCategory = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_category'])) {
        require_permission('create_categories');
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        if (!$name) {
            $error = 'Category name cannot be empty.';
        } else {
            query('INSERT INTO categories (name, description) VALUES ("' . escape($name) . '", "' . escape($description) . '")');
            flash_message('Category created.');
            redirect('categories.php');
        }
    }
    if (isset($_POST['update_category'])) {
        require_permission('edit_categories');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        if (!$name) {
            $error = 'Category name cannot be empty.';
        } else {
            query('UPDATE categories SET name = "' . escape($name) . '", description = "' . escape($description) . '" WHERE id = ' . $categoryId);
            flash_message('Category updated.');
            redirect('categories.php');
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    require_permission('edit_categories');
    $currentCategory = fetch_one(query('SELECT * FROM categories WHERE id = ' . (int)$_GET['id'] . ' LIMIT 1'));
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    require_permission('delete_categories');
    query('DELETE FROM categories WHERE id = ' . (int)$_GET['id']);
    flash_message('Category removed.');
    redirect('categories.php');
}

$categories = fetch_all(query('SELECT * FROM categories ORDER BY created_at DESC'));
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-tags me-2"></i>Manage categories</h1>
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <?php if (admin_has_permission($_SESSION['admin_id'], 'create_categories') || $currentCategory): ?>
        <form action="categories.php" method="post" class="form-grid">
            <?php if ($currentCategory): ?>
                <input type="hidden" name="category_id" value="<?php echo (int)$currentCategory['id']; ?>">
            <?php endif; ?>
            <label>Name</label>
            <input type="text" name="name" value="<?php echo sanitize($currentCategory['name'] ?? ''); ?>" required>
            <label>Description</label>
            <textarea name="description"><?php echo sanitize($currentCategory['description'] ?? ''); ?></textarea>
            <?php if ($currentCategory): ?>
                <button type="submit" name="update_category" class="button button-secondary"><i class="fas fa-save me-2"></i>Update category</button>
                <a href="categories.php" class="button" style="background: #6c757d;">Cancel</a>
            <?php else: ?>
                <button type="submit" name="create_category" class="button button-secondary"><i class="fas fa-plus me-2"></i>Add category</button>
            <?php endif; ?>
        </form>
    <?php else: ?>
        <p>You do not have permission to create categories.</p>
    <?php endif; ?>
</div>
<div class="card table-wrap">
    <h2>Existing categories</h2>
    <?php if (!$categories): ?>
        <p>No categories created yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo sanitize($category['name']); ?></td>
                        <td><?php echo sanitize($category['description']); ?></td>
                        <td><?php echo sanitize($category['created_at']); ?></td>
                        <td>
                            <?php if (admin_has_permission($_SESSION['admin_id'], 'edit_categories')): ?>
                                <a class="action-link" href="categories.php?action=edit&id=<?php echo (int)$category['id']; ?>"><i class="fas fa-edit me-1"></i>Edit</a>
                            <?php endif; ?>
                            <?php if (admin_has_permission($_SESSION['admin_id'], 'delete_categories')): ?>
                                <a class="action-link" href="categories.php?action=delete&id=<?php echo (int)$category['id']; ?>" onclick="return confirm('Delete this category?');"><i class="fas fa-trash-alt me-1"></i>Delete</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php';
