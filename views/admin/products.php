<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';
require_admin(); 

$base = '../../';
$controller = new productController();

$products = $controller->getAllProducts();
$categories = $controller->getAllCategories();

include __DIR__ . '/../layout/header.php';
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Manage Products</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<!-- Adding Product Form -->
<div class="panel" style="max-width: 100%; margin-bottom: 40px;">
    <h3 style="color: #3e2723; margin-top: 0;">Add a New Dress</h3>
    <form action="../../actions/add_product_action.php" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="name" required placeholder="e.g., Golden Abaya">
            </div>
            <div class="form-group">
                <label>Category:</label>
                <select name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price (GHS):</label>
                <input type="number" step="0.01" name="price" required placeholder="e.g., 1500.00">
            </div>
            <div class="form-group">
                <label>Stock Quantity:</label>
                <input type="number" name="stock" required min="1" value="10">
            </div>
            <!-- ADDED FABRIC AND SIZE -->
            <div class="form-group">
                <label>Fabric/Material:</label>
                <input type="text" name="fabric" required placeholder="e.g., Silk, Cotton">
            </div>
            <div class="form-group">
                <label>Available Sizes:</label>
                <input type="text" name="size" required placeholder="e.g., S, M, L, XL">
            </div>
        </div>
        
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; height: 100px;" placeholder="Describe the style, origin..."></textarea>
        </div>
        
        <div class="form-group">
            <label>Product Image (JPG/PNG):</label>
            <input type="file" name="image" required accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-gold" style="width: 200px;">Add Product</button>
    </form>
</div>

<!-- Products Table -->
<h3 style="color: #3e2723;">All Products</h3>
<div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
        <thead style="background-color: #f4f4f4; border-bottom: 2px solid #ddd;">
            <tr>
                <th style="padding: 15px;">Image</th>
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Category</th>
                <th style="padding: 15px;">Price</th>
                <th style="padding: 15px;">Stock</th>
                <th style="padding: 15px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #666;">No products found. Add your first dress above!</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;">
                            <?php if ($p['image_url']): ?>
                                <img src="<?= $base ?>images/products/<?= htmlspecialchars($p['image_url']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <span style="font-size: 12px; color: #999;">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; font-weight: bold;"><?= htmlspecialchars($p['product_name']) ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></td>
                        <td style="padding: 15px;">GHS <?= number_format($p['price'], 2) ?></td>
                        <td style="padding: 15px;"><?= $p['stock_quantity'] ?></td>
                        <td style="padding: 15px;">
                            <a href="edit_product.php?id=<?= $p['product_id'] ?>" style="color: #2563eb; text-decoration: none; font-weight: bold; margin-right: 15px;">
                                <i class="fa fa-pencil"></i> Edit
                            </a>
                            <a href="../../actions/delete_product_action.php?id=<?= $p['product_id'] ?>" onclick="return confirm('Are you sure you want to delete this product?');" style="color: #d32f2f; text-decoration: none; font-weight: bold;">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>