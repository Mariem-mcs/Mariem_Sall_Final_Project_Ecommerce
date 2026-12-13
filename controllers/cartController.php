<?php
require_once __DIR__ . '/../classes/cartClass.php';

class cartController {
    private $model;
    public function __construct() {
        $this->model = new cartClass(); 
    }
    public function addToCart($customer_id, $product_id, $quantity = 1, $size = null) { 
        return $this->model->addToCart($customer_id, $product_id, $quantity, $size); 
    }
    public function getCartItems($customer_id) { 
        return $this->model->getCartItems($customer_id); 
    }
    public function getCartCount($customer_id) { 
        return $this->model->getCartCount($customer_id); 
    }
    public function updateQuantity($cart_id, $qty) { 
        return $this->model->updateQuantity($cart_id, $qty); 
    }
    public function removeItem($cart_id) { 
        return $this->model->removeItem($cart_id); 
    }
    public function processPayment($customer_id, $reference, $amount, $delivery_address, $phone, $delivery_method, $delivery_fee, $shipping_country) { 
        return $this->model->processPayment($customer_id, $reference, $amount, $delivery_address, $phone, $delivery_method, $delivery_fee, $shipping_country); 
    }
    public function getAllOrders() {
        return $this->model->getAllOrders();
    }
    public function getMyOrders($customer_id) {
        return $this->model->getMyOrders($customer_id);
    }
    public function updateOrderStatus($order_id, $status, $pickup_location = null) {
        return $this->model->updateOrderStatus($order_id, $status, $pickup_location);
    }
}
?>