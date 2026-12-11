<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$base = '../';
$controller = new cartController();
$items = $controller->getCartItems($_SESSION['customer_id']);

include __DIR__ . '/layout/header.php';
?>
<div class="panel" style="max-width: 800px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723; text-align: center;">Your Shopping Cart</h2>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p style="text-align: center; margin: 30px 0;">Your cart is empty.</p>
        <a href="<?= $base ?>index.php" class="btn btn-gold" style="display: block; text-align: center; text-decoration: none;">Go Shopping</a>
    <?php else: ?>
        <form action="../actions/update_cart_action.php" method="POST">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <tr style="border-bottom: 2px solid #eee; text-align: left;">
                    <th style="padding: 10px;">Item</th>
                    <th style="padding: 10px;">Price</th>
                    <th style="padding: 10px;">Qty</th>
                    <th style="padding: 10px;">Total</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
                <?php $grand_total = 0; ?>
                <?php foreach ($items as $item): ?>
                    <?php $total = $item['price'] * $item['quantity']; $grand_total += $total; ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;">
                            <img src="<?= $base ?>images/products/<?= $item['image_url'] ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; float: left; margin-right: 15px;">
                            <span style="line-height: 50px; font-weight: bold;"><?= htmlspecialchars($item['product_name']) ?></span>
                        </td>
                        <td style="padding: 10px;">GHS <?= number_format($item['price'], 2) ?></td>
                        <td style="padding: 10px;">
                            <input type="number" name="update_qty[<?= $item['cart_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" style="width: 60px; padding: 5px; border: 1px solid #ccc; border-radius: 4px;">
                        </td>
                        <td style="padding: 10px; font-weight: bold;">GHS <?= number_format($total, 2) ?></td>
                        <td style="padding: 10px;">
                            <a href="../actions/remove_cart_action.php?id=<?= $item['cart_id'] ?>" style="color: #d32f2f; text-decoration: none; font-size: 18px;"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            
            <div style="text-align: right; margin-bottom: 20px; font-size: 22px; font-weight: bold;">
                Grand Total: <span style="color: #d4af37;"><?= format_price($grand_total) ?></span>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn" style="background: #666; width: auto;">Update Cart</button>
                <a href="checkout.php" class="btn btn-gold" style="text-decoration: none; text-align: center; flex-grow: 1;">Proceed to Checkout</a>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>