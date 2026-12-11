<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $controller = new cartController();
    if (isset($_POST['update_qty'])) {
        foreach ($_POST['update_qty'] as $cart_id => $qty) {
            if ((int)$qty >= 1) {
                $controller->updateQuantity((int)$cart_id, (int)$qty);
            }
        }
        $_SESSION['success'] = "Cart updated.";
    }
    redirect('../views/cart.php');
}
?>