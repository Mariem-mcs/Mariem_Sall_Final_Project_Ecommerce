<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

// Only admins can change order statuses:
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = trim(strip_tags($_POST['status']));
    
    $controller = new cartController();
    if ($controller->updateOrderStatus($order_id, $status)) {
        $_SESSION['success'] = "Order #$order_id status updated to $status.";
    } else {
        $_SESSION['error'] = "Failed to update order status.";
    }
}
redirect('../views/admin/orders.php');
?>