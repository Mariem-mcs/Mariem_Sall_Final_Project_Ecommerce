<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/cartController.php';
require_admin();

$base = '../../';
$controller = new cartController();
$orders = $controller->getAllOrders();

include __DIR__ . '/../layout/header.php';
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Orders Overview</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>

<div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 1000px;">
        <thead style="background-color: #f4f4f4; border-bottom: 2px solid #ddd;">
            <tr>
                <th style="padding: 15px;">Order ID</th>
                <th style="padding: 15px;">Customer Name</th>
                <th style="padding: 15px;">Date</th>
                <th style="padding: 15px;">Total (GHS)</th>
                <th style="padding: 15px;">Status</th>
                <th style="padding: 15px;">Action</th> <!-- NEW COLUMN -->
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #666;">No orders have been placed yet.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold;">#<?= $o['order_id'] ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($o['full_name']) ?></td>
                        <td style="padding: 15px;"><?= date('M d, Y', strtotime($o['order_date'])) ?></td>
                        <td style="padding: 15px; color: #d4af37; font-weight: bold;">GHS <?= number_format($o['total_amount'], 2) ?></td>
                        <td style="padding: 15px;">
                            <span style="background: <?= $o['status'] == 'Paid' ? '#ddffdd' : '#e0f2fe' ?>; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                                <?= htmlspecialchars($o['status']) ?>
                            </span>
                        </td>
                        <td style="padding: 15px;">
                            <form action="../../actions/update_order_status_action.php" method="POST" style="display: flex; gap: 10px; align-items: center; margin: 0;">
                                <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                <select name="status" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                                    <option value="Paid" <?= $o['status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="Shipped" <?= $o['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="Delivered" <?= $o['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>

                                <!-- Pickup Location Input: -->
                                <input type="text" name="pickup_location" placeholder="Pickup Station (e.g., Rimbo)" 
                                       value="<?= htmlspecialchars($o['pickup_location'] ?? '') ?>" 
                                       style="padding: 8px; width: 180px; border: 1px solid #ccc; border-radius: 4px;">

                                <button type="submit" class="btn" style="padding: 8px 15px; width: auto; font-size: 14px;">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>