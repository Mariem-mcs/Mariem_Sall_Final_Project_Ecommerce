<?php
require_once __DIR__ . '/../classes/customerClass.php'; 

class customerController { 
    private $model;
    public function __construct() {
        $this->model = new customerClass(); 
    }
    public function processRegistration($data) {
        if ($this->model->emailExists($data['email'])) {
            return ['success' => false, 'message' => 'Email is already registered.'];
        }
        
        if ($this->model->register($data['name'], $data['email'], $data['password'], $data['phone'], $data['city'])) {
            return ['success' => true, 'message' => 'Registration successful! Please log in.'];
        }
        return ['success' => false, 'message' => 'Registration failed.'];
    }
    public function processLogin($email, $password) {
        $user = $this->model->login($email, $password);
        if ($user) {
            return ['success' => true, 'customer' => $user];
        }
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }
    
    public function getAllCustomers() {
        return $this->model->getAllCustomers();
    }
}
?>