<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';
require_admin();

$base = '../../';
$controller = new productController();
$products = $controller->getAllProducts();

include __DIR__ . '/../layout/header.php';
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Store Inventory</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>
<div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
        <thead style="background-color: #f4f4f4; border-bottom: 2px solid #ddd;">
            <tr>
                <th style="padding: 15px;">Image</th>
                <th style="padding: 15px;">Product Name</th>
                <th style="padding: 15px;">Category</th>
                <th style="padding: 15px;">Price (GHS)</th>
                <th style="padding: 15px;">Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #666;">No products in inventory.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;">
                            <?php if ($p['image_url']): ?>
                                <img src="<?= $base ?>images/products/<?= htmlspecialchars($p['image_url']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; font-weight: bold;"><?= htmlspecialchars($p['product_name']) ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></td>
                        <td style="padding: 15px;">GHS <?= number_format($p['price'], 2) ?></td>
                        <td style="padding: 15px;">
                            <span style="background: <?= $p['stock_quantity'] > 0 ? '#ddffdd' : '#ffdddd' ?>; color: <?= $p['stock_quantity'] > 0 ? '#270' : '#a00' ?>; padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                                <?= $p['stock_quantity'] ?> in stock
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>