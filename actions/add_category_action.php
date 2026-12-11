<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/productController.php';

require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['category_name'])) {
    $name = trim(strip_tags($_POST['category_name']));
    
    $controller = new productController();
    if ($controller->addCategory($name)) {
        $_SESSION['success'] = 'Category added successfully!';
    } else {
        $_SESSION['error'] = 'Failed to add category.';
    }
}
redirect('../views/admin/categories.php');
?>