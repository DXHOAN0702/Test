<?php
class User {
    public $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // Đăng ký người dùng mới
    // models/User.php

public function register($full_name, $email, $password, $phone) {
    // Đổi 'password' thành 'password_hash'
    $sql = "INSERT INTO users (full_name, email, password_hash, phone) 
            VALUES (:full_name, :email, :password, :phone)";
    
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':full_name' => $full_name,
        ':email' => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':phone' => $phone
    ]);
}

    // Tìm người dùng theo Email để đăng nhập
    public function getUserByEmail($email) {
    // Đảm bảo có SELECT * hoặc ít nhất là SELECT ..., role
    $sql = "SELECT * FROM users WHERE email = :email"; 
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':email' => $email]);
    return $stmt->fetch();
}
    public function getAllUsers() {
    $sql = "SELECT * FROM users ORDER BY id DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

public function getUserById($id) {
    $sql = "SELECT * FROM users WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

public function update($id, $full_name, $phone, $role) {
    $sql = "UPDATE users SET full_name = :full_name, phone = :phone, role = :role WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([':full_name' => $full_name, ':phone' => $phone, ':role' => $role, ':id' => $id]);
}

public function delete($id) {
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([':id' => $id]);
}
}