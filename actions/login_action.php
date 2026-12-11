<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/customerController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../views/login.php');
}

$email = trim(strip_tags($_POST['email']));
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    $_SESSION['error'] = 'Please enter both email and password.';
    redirect('../views/login.php');
}

$controller = new customerController();
$result = $controller->processLogin($email, $password);

if ($result['success']) {
    $customer = $result['customer'];
    $_SESSION['customer_id'] = $customer['customer_id'];
    $_SESSION['customer_name'] = $customer['full_name'];
    $_SESSION['user_role'] = $customer['user_role'];
    $_SESSION['customer_email'] = $customer['email'];
    $_SESSION['customer_phone'] = $customer['phone'];
    
    // Redirecting based on role:
    if ($_SESSION['user_role'] == 1) {
        redirect('../views/admin/index.php'); 
    } else {
        redirect('../index.php'); 
    }
} else {
    $_SESSION['error'] = $result['message'];
    redirect('../views/login.php');
}
?>