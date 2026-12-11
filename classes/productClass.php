<?php
require_once __DIR__ . '/../core/Database.php';

class productClass extends Database {
    public function addProduct($category_id, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr = null) {
        $stmt = $this->conn->prepare("INSERT INTO products (category_id, product_name, description, price, image_url, stock_quantity, fabric, sizes, description_fr) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdsisss", $category_id, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr);
        return $stmt->execute();
    }
    
    public function getAllProducts() {
        $result = $this->conn->query("
            SELECT p.*, c.category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            ORDER BY p.product_id DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function updateProduct($id, $category_id, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr = null) {
        $stmt = $this->conn->prepare("UPDATE products SET category_id=?, product_name=?, description=?, price=?, image_url=?, stock_quantity=?, fabric=?, sizes=?, description_fr=? WHERE product_id=?");
        // Added an extra 's' to the bind string, and added $description_fr to the end
        $stmt->bind_param("issdsisssi", $category_id, $name, $desc, $price, $image, $stock, $fabric, $size, $description_fr, $id);
        return $stmt->execute();
    }
    public function deleteProduct($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function getAllCategories() {
        $result = $this->conn->query("SELECT * FROM categories ORDER BY category_name ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getProductsByCategory($cat_id) {
        $stmt = $this->conn->prepare("
            SELECT p.*, c.category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE p.category_id = ?
            ORDER BY p.product_id DESC
        ");
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // To Add category method:
    public function addCategory($name) {
        $stmt = $this->conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }
    
    // Dashboard Stats:
    public function getDashboardStats() {
        $stats = ['products' => 0, 'orders' => 0, 'customers' => 0];
    
        $result = $this->conn->query("SELECT COUNT(*) as count FROM products");
        if ($result) $stats['products'] = $result->fetch_assoc()['count'];
        $result = $this->conn->query("SELECT COUNT(*) as count FROM orders");
        if ($result) $stats['orders'] = $result->fetch_assoc()['count'];
        $result = $this->conn->query("SELECT COUNT(*) as count FROM customers WHERE user_role = 2");
        if ($result) $stats['customers'] = $result->fetch_assoc()['count'];
        return $stats;
    }
}
?>