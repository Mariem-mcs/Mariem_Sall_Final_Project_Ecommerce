<?php
require_once __DIR__ . '/../classes/supportClass.php';

class supportController {
    private $model;
    public function __construct() {
        $this->model = new supportClass();
    }
    public function createTicket($customer_id, $order_id, $message) {
        return $this->model->createTicket($customer_id, $order_id, $message);
    }
    public function getAllTickets() {
        return $this->model->getAllTickets();
    }
}
?>