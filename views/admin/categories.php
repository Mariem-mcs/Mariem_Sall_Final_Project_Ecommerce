<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';
require_admin();

$base = '../../';
$controller = new productController();
$categories = $controller->getAllCategories();

include __DIR__ . '/../layout/header.php';
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Manage Categories</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="panel" style="max-width: 600px; margin-bottom: 30px;">
    <h3 style="color: #3e2723; margin-top: 0;">Add New Category</h3>
    <form action="../../actions/add_category_action.php" method="POST" style="display: flex; gap: 10px;">
        <input type="text" name="category_name" required placeholder="e.g., Wedding Guest Dresses" style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
        <button type="submit" class="btn btn-gold" style="width: 150px;">Add Category</button>
    </form>
</div>

<div class="panel" style="max-width: 600px;">
    <h3 style="color: #3e2723; margin-top: 0;">Current Categories</h3>
    <ul style="font-size: 18px; line-height: 2; padding-left: 20px;">
        <?php foreach ($categories as $cat): ?>
            <li><i class="fa fa-tag" style="color: #d4af37; margin-right: 10px;"></i> <?= htmlspecialchars($cat['category_name']) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>