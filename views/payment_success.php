<?php
require_once __DIR__ . '/../core/core.php';

if (!is_logged_in()) redirect('login.php');
$base = '../';
$reference = $_GET['reference'] ?? '';
$order = null;
$total_paid = null;
if ($reference) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE payment_reference = ? AND customer_id = ? LIMIT 1");
        $stmt->execute([$reference, $_SESSION['customer_id']]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            $total_paid = $order['total_amount'];
        }
    } catch (Exception $e) {
    }
}

include __DIR__ . '/layout/header.php';
?>

<div class="panel" style="text-align: center; max-width: 600px; margin-top: 50px; padding: 40px; margin-left: auto; margin-right: auto;">
    
    <!-- Success Icon -->
    <i class="fa fa-check-circle" style="font-size: 90px; color: #4CAF50; margin-bottom: 20px;"></i>
    
    <h1 style="font-family: Georgia, serif; color: #3e2723; margin-top: 0;">Payment Successful!</h1>
        <?php if ($order): ?>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
            Reference: <strong><?= htmlspecialchars($reference) ?></strong><br>
            Amount Paid: <strong>GHS <?= number_format((float)$total_paid, 2) ?></strong>
        </p>
    <?php endif; ?>

    <p style="color: #666; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
        Thank you for shopping with <strong>Dar Al'Jamal</strong>. 
        Your order has been placed and your payment was received securely. 
        A digital receipt has been sent to your email address.
    </p>
    
    <!-- Action Buttons -->
    <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
        <a href="<?= $base ?>views/my_orders.php" class="btn" style="text-decoration: none; width: auto; padding: 12px 25px; background: #2563eb;">
            <i class="fa fa-truck"></i> Track My Order
        </a>
        <a href="<?= $base ?>index.php" class="btn btn-gold" style="text-decoration: none; width: auto; padding: 12px 25px;">
            Continue Shopping
        </a>
    </div>

</div>
<?php include __DIR__ . '/layout/footer.php'; ?>