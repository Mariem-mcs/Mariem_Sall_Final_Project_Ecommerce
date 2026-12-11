<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/productController.php';
require_admin();

if (isset($_GET['id'])) {
    $controller = new productController();
    if ($controller->deleteProduct((int)$_GET['id'])) {
        $_SESSION['success'] = 'Product deleted.';
    }
}
redirect('../views/admin/products.php');
?>