<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

// 1. To ensure user is logged in
if (!is_logged_in()) {
    $_SESSION['error'] = "Please log in to add items to your cart.";
    redirect('../views/login.php');
}

// 2. To ensure the request is a POST:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}

$product_id = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);
$size = $_POST['size'] ?? null; 

if ($product_id <= 0) {
    $_SESSION['error'] = "Invalid product.";
    redirect('../index.php');
}

$controller = new cartController();
$result = $controller->addToCart($_SESSION['customer_id'], $product_id, $quantity, $size);

// 3. To handle the result:
if ($result === true) {
    $_SESSION['success'] = "Item added to cart!";
    redirect('../views/cart.php');
} elseif ($result === "invalid_size") {
    $_SESSION['error'] = "The size you selected is not available for this product.";
    redirect('../views/product_details.php?id=' . $product_id);
} else {
    // If it's "out_of_stock" or any other database failure
    $_SESSION['error'] = "Product is out of stock or the requested quantity is unavailable.";
    redirect('../views/product_details.php?id=' . $product_id);
}
?>