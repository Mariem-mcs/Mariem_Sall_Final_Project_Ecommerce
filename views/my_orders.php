<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted sections:
 * - Assisting with the conditional logic for the dynamic progress bar (International vs. Ghana Pickup vs. Delivery).
 *
 * Independently developed:
 * - Order history card UI, progress bar styling, and integration with the support ticket system.
 * - Fetching and displaying order items and shipping information.
 */

require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

if (!is_logged_in()) redirect('login.php');

$base = '../';
$controller = new cartController();
$orders = $controller->getMyOrders($_SESSION['customer_id']);

include __DIR__ . '/layout/header.php';
?>
<div class="panel" style="max-width: 900px; margin-top: 50px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723; text-align: center; margin-bottom: 30px;">
        <?= __('my_orders') ?>
    </h2>
    <?php if (empty($orders)): ?>
        <p style="text-align: center; color: #666;">You have no orders yet.</p>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div style="border: 1px solid #eee; border-radius: 8px; margin-bottom: 25px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                
                <!-- Order Header -->
                <div style="background: #f9f6f0; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h3 style="margin: 0; font-family: Georgia, serif; color: #3e2723; font-size: 20px;">
                            <?= __('order') ?> #<?= $order['order_id'] ?>
                        </h3>
                        <small style="color: #777;"><i class="fa fa-calendar"></i> <?= __('placed_on') ?> <?= date('M d, Y', strtotime($order['order_date'])) ?></small>
                    </div>
                    <a href="contact.php?order=<?= $order['order_id'] ?>" class="btn" style="width: auto; background: #2563eb; font-size: 14px; padding: 8px 15px; text-decoration: none;">
                        <i class="fa fa-envelope"></i> <?= __('contact_support') ?>
                    </a>
                </div>

                <!-- Progress Bar  -->
                <div style="padding: 20px; border-bottom: 1px solid #eee;">
                    <?php 
                        $status = strtolower($order['status'] ?? 'paid'); 
                        $progress = 33;
                        if ($status === 'shipped') $progress = 66;
                        if ($status === 'delivered') $progress = 100;

                        // FIXED: 3-Way Logic
                        $country = strtolower($order['shipping_country'] ?? 'ghana');
                        $method = strtolower($order['delivery_method'] ?? 'delivery');

                        if ($country !== 'ghana') {
                            // International Orders (Niger, Chad, Burkina)
                            $step2 = __('shipped');
                            $step3 = __('delivered');
                        } elseif ($method === 'pickup') {
                            // Ghana Pickup
                            $step2 = __('ready_for_pickup');
                            $step3 = __('picked_up');
                        } else {
                            // Ghana Home Delivery
                            $step2 = __('out_for_delivery');
                            $step3 = __('delivered');
                        }
                    ?>
                    <div style="background: #eee; height: 8px; border-radius: 4px; margin-bottom: 15px; position: relative;">
                        <div style="background: #d4af37; width: <?= $progress ?>%; height: 100%; border-radius: 4px; transition: 0.5s;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: bold; color: #d4af37;">
                        <span><?= __('paid') ?></span>
                        <span><?= $step2 ?></span>
                        <span><?= $step3 ?></span>
                    </div>
                </div>

                <!-- Order Details -->
                <div style="padding: 20px; display: flex; flex-wrap: wrap; gap: 20px;">
                    
                    <!-- Items List -->
                    <div style="flex: 1; min-width: 250px;">
                        <h4 style="margin-top: 0; font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 10px;"><?= __('items') ?></h4>
                        <?php foreach ($order['items'] as $item): ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px;">
                                <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['product_name']) ?> <?= !empty($item['size']) ? '(Size: '.$item['size'].')' : '' ?></span>
                                <span style="color: #666;">GHS <?= number_format($item['price_at_purchase'], 2) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Shipping Info -->
                    <div style="flex: 1; min-width: 250px; background: #f9f6f0; padding: 15px; border-radius: 6px;">
                        <p style="margin: 0 0 10px 0; font-size: 14px;"><strong><?= __('shipping_to') ?>:</strong> <?= htmlspecialchars($order['shipping_country'] ?? 'N/A') ?></p>
                        <p style="margin: 0 0 10px 0; font-size: 14px;"><strong><?= __('method') ?>:</strong> <?= htmlspecialchars($order['delivery_method'] ?? 'Home Delivery') ?></p>
                        
                        <?php if (!empty($order['pickup_location'])): ?>
                            <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px; margin-bottom: 10px;">
                                <strong style="color: #856404;"><i class="fa fa-map-marker"></i> Pickup Station:</strong><br>
                                <span style="color: #856404; font-size: 15px;"><?= htmlspecialchars($order['pickup_location']) ?></span>
                            </div>
                        <?php endif; ?>

                        <p style="margin: 0; font-size: 16px; font-weight: bold; color: #3e2723; border-top: 1px dashed #ccc; padding-top: 10px; display: flex; justify-content: space-between;">
                            <span><?= __('total_paid') ?>:</span>
                            <span style="color: #d4af37;">GHS <?= number_format($order['total_amount'], 2) ?></span>
                        </p>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>