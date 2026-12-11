<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';
if (is_logged_in() && isset($_GET['id'])) {
    $controller = new cartController();
    $controller->removeItem((int)$_GET['id']);
    $_SESSION['success'] = "Item removed from cart.";
}
redirect('../views/cart.php');
?>