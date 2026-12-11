<?php
require_once __DIR__ . '/../core/Database.php';

class customerClass extends Database {
    public function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT email FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
    public function register($name, $email, $password, $phone, $city) {
        $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
        $role = 2;
        $stmt = $this->conn->prepare("INSERT INTO customers (full_name, email, password, phone, city, user_role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $name, $email, $hashed_pass, $phone, $city, $role);
        return $stmt->execute();
    }
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
        public function getAllCustomers() {
        $result = $this->conn->query("SELECT * FROM customers WHERE user_role = 2 ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>