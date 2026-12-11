<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/productController.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new productController();
    $old = $controller->getProductById((int)$_POST['id']);
    
    $fabric = $_POST['fabric'] ?? $old['fabric'];
    $sizes = $_POST['sizes'] ?? $old['sizes']; 
    $description_fr = $_POST['description_fr'] ?? $old['description_fr']; 

    $controller->updateProduct(
        (int)$_POST['id'], 
        $old['category_id'], 
        $_POST['name'], 
        $_POST['description'], 
        (float)$_POST['price'], 
        $old['image_url'], 
        (int)$_POST['stock'], 
        $fabric, 
        $sizes,
        $description_fr 
    );
    $_SESSION['success'] = 'Product updated.';
}
redirect('../views/admin/products.php');
?>