<?php
/*
 * AI Contribution: 25%
 * Independent Contribution: 75%
 *
 * AI-assisted sections:
 * - Generating the server-side logic to validate if a submitted size exists in the database.
 * - Assisting with the array mapping logic to compare submitted sizes with available sizes.
 *
 * Independently developed:
 * - Database schema design for the cart and orders.
 * - Core CRUD operations and SQL queries.
 * - Payment processing transaction logic.
 */
require_once __DIR__ . '/../core/Database.php';

class cartClass extends Database {
    public function addToCart($customer_id, $product_id, $quantity = 1, $size = null) {
        // 1. To fetch stock and available sizes:
        $stmt = $this->conn->prepare("SELECT stock_quantity, sizes FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if (!$product || $product['stock_quantity'] < $quantity) {
            return "out_of_stock"; 
        }
        if (!empty($product['sizes']) && $size !== null) {
            $availableSizes = array_map('trim', explode(',', strtoupper($product['sizes'])));
            $submittedSize = strtoupper(trim($size));
            
            if (!in_array($submittedSize, $availableSizes)) {
                return "invalid_size"; 
            }
        }
        if ($size === null) {
            $stmt = $this->conn->prepare("SELECT cart_id, quantity FROM cart WHERE customer_id = ? AND product_id = ? AND size IS NULL");
            $stmt->bind_param("ii", $customer_id, $product_id);
        } else {
            $stmt = $this->conn->prepare("SELECT cart_id, quantity FROM cart WHERE customer_id = ? AND product_id = ? AND size = ?");
            $stmt->bind_param("iis", $customer_id, $product_id, $size);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $new_qty = $row['quantity'] + $quantity;
            $stmt = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
            $stmt->bind_param("ii", $new_qty, $row['cart_id']);
            return $stmt->execute();
        } else {
            $stmt = $this->conn->prepare("INSERT INTO cart (customer_id, product_id, quantity, size) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $customer_id, $product_id, $quantity, $size);
            return $stmt->execute();
        }
    } 
    public function getCartItems($customer_id) {
        $stmt = $this->conn->prepare("
            SELECT c.*, p.product_name, p.price, p.image_url 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.customer_id = ?
        ");
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }
    public function getCartCount($customer_id) {
        $stmt = $this->conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE customer_id = ?");
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['total'] ? (int)$row['total'] : 0;
    }
    public function updateQuantity($cart_id, $qty) {
        if ($qty < 1) return false;
        $stmt = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
        $stmt->bind_param("ii", $qty, $cart_id);
        return $stmt->execute();
    }
    public function removeItem($cart_id) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE cart_id = ?");
        $stmt->bind_param("i", $cart_id);
        return $stmt->execute();
    }
    public function processPayment($customer_id, $reference, $amount, $delivery_address, $phone, $delivery_method, $delivery_fee, $shipping_country) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO orders (customer_id, total_amount, delivery_fee, reference, delivery_address, phone, delivery_method, shipping_country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iddsssss", $customer_id, $amount, $delivery_fee, $reference, $delivery_address, $phone, $delivery_method, $shipping_country);
            $stmt->execute();
            $order_id = $this->conn->insert_id;
            
            $stmt = $this->conn->prepare("
                INSERT INTO order_details (order_id, product_id, quantity, price_at_purchase, size) 
                SELECT ?, c.product_id, c.quantity, p.price, c.size 
                FROM cart c JOIN products p ON c.product_id = p.product_id 
                WHERE c.customer_id = ?
            ");
            $stmt->bind_param("ii", $order_id, $customer_id);
            $stmt->execute();
            
            $stmt = $this->conn->prepare("DELETE FROM cart WHERE customer_id = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();

            $this->conn->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->conn->rollback();
            die("<h3 style='color:red; padding: 20px; background: #ffe6e6;'>Database Error: " . $e->getMessage() . "</h3>");
        }
    }
    public function getMyOrders($customer_id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY order_date DESC");
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        foreach ($orders as &$order) {
            $stmt = $this->conn->prepare("
                SELECT od.quantity, od.price_at_purchase, od.size, p.product_name, p.image_url 
                FROM order_details od 
                JOIN products p ON od.product_id = p.product_id 
                WHERE od.order_id = ?
            ");
            $stmt->bind_param("i", $order['order_id']);
            $stmt->execute();
            $itemResult = $stmt->get_result();
            
            $items = [];
            while ($item = $itemResult->fetch_assoc()) {
                $items[] = $item;
            }
            $order['items'] = $items;
        }
        return $orders;
    }
    public function updateOrderStatus($order_id, $status, $pickup_location = null) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = ?, pickup_location = ? WHERE order_id = ?");
        $stmt->bind_param("ssi", $status, $pickup_location, $order_id);
        return $stmt->execute();
    }
    public function getAllOrders() {
        $result = $this->conn->query("
            SELECT o.*, c.full_name, c.email 
            FROM orders o 
            JOIN customers c ON o.customer_id = c.customer_id 
            ORDER BY o.order_date DESC
        ");
        
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        foreach ($orders as &$order) {
            $stmt = $this->conn->prepare("
                SELECT od.quantity, od.price_at_purchase, p.product_name 
                FROM order_details od 
                JOIN products p ON od.product_id = p.product_id 
                WHERE od.order_id = ?
            ");
            $stmt->bind_param("i", $order['order_id']);
            $stmt->execute();
            $itemResult = $stmt->get_result();
            
            $items = [];
            while ($item = $itemResult->fetch_assoc()) {
                $items[] = $item;
            }
            $order['items'] = $items;
        }
        return $orders;
    }
}
?>