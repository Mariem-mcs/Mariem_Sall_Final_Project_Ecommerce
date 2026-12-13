<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/supportController.php'; 

if (!is_logged_in()) redirect('login.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $order_id = (int)$_POST['order_id'];
    $message = trim($_POST['message']);
    if (empty($message)) {
        $_SESSION['error'] = "Message cannot be empty.";
        redirect('../views/contact.php?order=' . $order_id);
    }
    $controller = new supportController(); 
    
    if ($controller->createTicket($customer_id, $order_id, $message)) {
        $_SESSION['success'] = "Your message has been sent to support!";
        redirect('../views/my_orders.php');
    } else {
        $_SESSION['error'] = "Error sending message. Please try again.";
        redirect('../views/contact.php?order=' . $order_id);
    }
}
?>