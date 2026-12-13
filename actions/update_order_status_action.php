<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $pickup_location = $_POST['pickup_location'] ?? null;
    $controller = new cartController();
    
    if ($controller->updateOrderStatus($order_id, $status, $pickup_location)) {
        $_SESSION['success'] = "Order updated successfully.";
    } else {
        $_SESSION['error'] = "Error updating order.";
    }
    
    redirect('../views/admin/orders.php'); 
}
?>