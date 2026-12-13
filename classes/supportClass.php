<?php
require_once __DIR__ . '/../core/Database.php';

class supportClass extends Database {
    
    public function createTicket($customer_id, $order_id, $message) {
        $stmt = $this->conn->prepare("INSERT INTO support_tickets (customer_id, order_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $customer_id, $order_id, $message);
        return $stmt->execute();
    }
    public function getAllTickets() {
        $result = $this->conn->query("
            SELECT t.*, c.full_name, c.email 
            FROM support_tickets t 
            JOIN customers c ON t.customer_id = c.customer_id 
            ORDER BY t.created_at DESC
        ");
        $tickets = [];
        while ($row = $result->fetch_assoc()) {
            $tickets[] = $row;
        }
        
        return $tickets;
    }
}
?>