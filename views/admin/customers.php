<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/customerController.php';
require_admin();

$base = '../../';
$controller = new customerController();
$customers = $controller->getAllCustomers();

include __DIR__ . '/../layout/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="font-family: Georgia, serif; color: #3e2723;">Registered Customers</h2>
    <a href="index.php" style="color: #3e2723; text-decoration: none; font-weight: bold;">&larr; Back to Dashboard</a>
</div>
<div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 800px;">
        <thead style="background-color: #f4f4f4; border-bottom: 2px solid #ddd;">
            <tr>
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Email</th>
                <th style="padding: 15px;">Phone</th>
                <th style="padding: 15px;">City</th>
                <th style="padding: 15px;">Joined Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #666;">No customers have registered yet.</td></tr>
            <?php else: ?>
                <?php foreach ($customers as $c): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold;"><?= htmlspecialchars($c['full_name']) ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($c['email']) ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($c['phone']) ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($c['city']) ?></td>
                        <td style="padding: 15px;"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>