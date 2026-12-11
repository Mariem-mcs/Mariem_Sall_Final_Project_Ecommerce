<?php
require_once __DIR__ . '/../classes/productClass.php';

class productController {
    private $model;
    public function __construct() {
        $this->model = new productClass();
    }
    public function addProduct($cat, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr = null) {
        return $this->model->addProduct($cat, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr);
    }
    public function getAllProducts() {
        return $this->model->getAllProducts();
    }
    public function getProductById($id) {
        return $this->model->getProductById($id);
    }
    public function updateProduct($id, $cat, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr = null) {
        return $this->model->updateProduct($id, $cat, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr);
    }
    
    public function deleteProduct($id) {
        return $this->model->deleteProduct($id);
    }
    
    public function getAllCategories() {
        return $this->model->getAllCategories();
    }
    
    public function getProductsByCategory($cat_id) {
        return $this->model->getProductsByCategory($cat_id);
    }

    // The method to add a category:
    public function addCategory($name) {
        return $this->model->addCategory($name);
    }

    // The method to fetch stats for the Admin Dashboard:
    public function getDashboardStats() {
        return $this->model->getDashboardStats();
    }
}
?>