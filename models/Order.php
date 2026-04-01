<?php
class Order {
    public $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // Lấy danh sách tất cả đơn hàng kèm tên người dùng
    public function getAllOrders() {
        $sql = "SELECT orders.*, users.full_name 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                ORDER BY orders.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy thông tin chi tiết một đơn hàng
    public function getOrderById($id) {
        $sql = "SELECT orders.*, users.full_name, users.email, users.phone 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                WHERE orders.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Lấy các sản phẩm trong đơn hàng
    public function getOrderItems($order_id) {
        $sql = "SELECT order_items.*, products.name 
                FROM order_items 
                JOIN product_variants ON order_items.variant_id = product_variants.id
                JOIN products ON product_variants.product_id = products.id
                WHERE order_items.order_id = :order_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':order_id' => $order_id]);
        return $stmt->fetchAll();
    }

    // Cập nhật trạng thái đơn hàng và trạng thái thanh toán
    public function updateStatus($id, $order_status, $payment_status) {
        $sql = "UPDATE orders SET order_status = :order_status, payment_status = :payment_status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':order_status' => $order_status,
            ':payment_status' => $payment_status,
            ':id' => $id
        ]);
    }
}