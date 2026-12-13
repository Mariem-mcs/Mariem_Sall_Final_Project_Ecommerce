<?php
require_once __DIR__ . '/../core/core.php';
if (!is_logged_in()) redirect('login.php');

$base = '../';
$order_id = $_GET['order'] ?? 'N/A';
include __DIR__ . '/layout/header.php';
?>

<div class="panel" style="max-width: 600px; margin: 50px auto; padding: 30px; text-align: center;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Contact Support</h2>
    <p style="color: #666; margin-bottom: 20px;">
        Need help with your order? Send us a message and we will get back to you within 24 hours.
    </p>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form action="../actions/contact_support_action.php" method="POST">
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order_id) ?>">
        
        <div class="form-group" style="text-align: left;">
            <label>Order Number:</label>
            <input type="text" value="#<?= htmlspecialchars($order_id) ?>" readonly style="background: #f9f6f0; cursor: not-allowed;">
        </div>
        <div class="form-group" style="text-align: left;">
            <label>Your Message:</label>
            <textarea name="message" required style="height: 100px;" placeholder="Describe your issue here..."></textarea>
        </div>
        <button type="submit" class="btn btn-gold">Send Message</button>
        <a href="my_orders.php" style="display: block; margin-top: 15px; color: #666; text-decoration: none;">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>