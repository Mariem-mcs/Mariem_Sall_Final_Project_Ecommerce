<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/cartController.php'; 
require_admin();

$base = '../../';
$cartController = new cartController();
$orders = $cartController->getAllOrders(); 

include __DIR__ . '/../layout/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Customer Orders</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>
<?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 1000px;">
        <thead style="background-color: #f4f4f4; border-bottom: 2px solid #ddd;">
            <tr>
                <th style="padding: 15px;">Order ID</th>
                <th style="padding: 15px;">Customer Info</th>
                <th style="padding: 15px;">Items to Pack</th>
                <th style="padding: 15px;">Total (GHS)</th>
                <th style="padding: 15px;">Status</th>
                <th style="padding: 15px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #666;">No orders yet.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold;">#<?= $o['order_id'] ?><br><small style="color:#666; font-weight:normal;"><?= date('M d, Y', strtotime($o['order_date'])) ?></small></td>
                        
                        <td style="padding: 15px;">
                            <strong><?= htmlspecialchars($o['full_name']) ?></strong><br>
                            <small style="color: #666;"><i class="fa fa-phone"></i> <?= htmlspecialchars($o['phone']) ?></small><br>
                            
                            <!-- INTERNATIONAL BADGE -->
                            <?php if ($o['shipping_country'] !== 'Ghana'): ?>
                                <span style="background: #fef08a; color: #854d0e; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-top: 5px; display: inline-block;">🌍 INTERNATIONAL: <?= htmlspecialchars($o['shipping_country']) ?></span><br>
                            <?php endif; ?>

                            <?php if ($o['delivery_method'] == 'Pickup'): ?>
                                <span style="background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-top: 5px; display: inline-block;">CAMPUS PICKUP</span>
                            <?php else: ?>
                                <small style="color: #666;"><i class="fa fa-map-marker"></i> <?= htmlspecialchars($o['delivery_address']) ?></small>
                            <?php endif; ?>
                        </td>

                        <td style="padding: 15px; font-size: 14px;">
                            <ul style="margin: 0; padding-left: 15px;">
                                <?php foreach ($o['items'] as $item): ?>
                                    <li><?= $item['quantity'] ?>x <?= htmlspecialchars($item['product_name']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>

                        <!-- UPDATED: Shows the delivery fee breakdown -->
                        <td style="padding: 15px;">
                            <strong style="color: #d4af37;">GHS <?= number_format($o['total_amount'], 2) ?></strong><br>
                            <small style="color: #666;">(Shipping: GHS <?= number_format($o['delivery_fee'], 2) ?>)</small>
                        </td>
                        
                        <td style="padding: 15px;">
                            <span style="background: <?= $o['status'] == 'Paid' ? '#ddffdd' : '#e0f2fe' ?>; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                                <?= htmlspecialchars($o['status']) ?>
                            </span>
                        </td>
                        
                        <td style="padding: 15px;">
                            <form action="../../actions/update_order_status_action.php" method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                <select name="status" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                                    <option value="Paid" <?= $o['status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="Shipped" <?= $o['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="Delivered" <?= $o['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>
                                <button type="submit" class="btn" style="padding: 5px 10px; font-size: 12px; width: auto;">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>