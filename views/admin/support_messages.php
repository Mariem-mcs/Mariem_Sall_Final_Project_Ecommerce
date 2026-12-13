<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/supportController.php'; // Changed to Controller
require_admin();

$base = '../../';
include __DIR__ . '/layout/header.php';
$controller = new supportController(); // Use the Controller
$tickets = $controller->getAllTickets();
?>
<div class="panel" style="max-width: 900px; margin-top: 50px;">
    <h2>Customer Support Messages</h2>
    <?php if (empty($tickets)): ?>
        <p>No messages yet.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #f9f6f0; text-align: left;">
                <th style="padding: 10px; border-bottom: 1px solid #ddd;">Date</th>
                <th style="padding: 10px; border-bottom: 1px solid #ddd;">Customer</th>
                <th style="padding: 10px; border-bottom: 1px solid #ddd;">Order</th>
                <th style="padding: 10px; border-bottom: 1px solid #ddd;">Message</th>
            </tr>
            <?php foreach ($tickets as $t): ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= date('M d, Y H:i', strtotime($t['created_at'])) ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= htmlspecialchars($t['full_name']) ?><br><small><?= htmlspecialchars($t['email']) ?></small></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">#<?= $t['order_id'] ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= nl2br(htmlspecialchars($t['message'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>