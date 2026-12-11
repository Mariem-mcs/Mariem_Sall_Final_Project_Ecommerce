<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';
require_admin();

$controller = new productController();
$product = $controller->getProductById((int)$_GET['id']);
if (!$product) redirect('products.php');

$base = '../../';
include __DIR__ . '/../layout/header.php';
?>
<div class="panel" style="max-width: 100%;">
    <h2>Edit Product: <?= htmlspecialchars($product['product_name']) ?></h2>
    <form action="../../actions/update_product_action.php" method="POST">
        <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
        
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['product_name']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Price (GHS):</label>
            <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
        </div>
        
        <div class="form-group">
            <label>Stock:</label>
            <input type="number" name="stock" value="<?= $product['stock_quantity'] ?>" required>
        </div>
        <div class="form-group">
            <label>Description (English):</label>
            <textarea name="description" required style="height: 100px;"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Description (French / Français):</label>
            <textarea name="description_fr" style="height: 100px;"><?= htmlspecialchars($product['description_fr'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Fabric / Material:</label>
            <input type="text" name="fabric" value="<?= htmlspecialchars($product['fabric'] ?? '') ?>" placeholder="e.g., Cotton, Viscose" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
        </div>

        <div class="form-group">
            <label>Available Sizes (separated by commas):</label>
            <input type="text" name="sizes" value="<?= htmlspecialchars($product['sizes'] ?? '') ?>" placeholder="e.g., S, M, L, XL" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
        </div>
        
        <button type="submit" class="btn btn-gold">Update Product</button>
    </form>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>