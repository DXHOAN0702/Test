<?php
class OrderController {
    public $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function index() {
        $orders = $this->orderModel->getAllOrders();
        require_once './views/orders/admin_list.php';
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: ?act=admin-orders'); exit(); }

        $order = $this->orderModel->getOrderById($id);
        $orderItems = $this->orderModel->getOrderItems($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $new_order_status = $_POST['order_status'] ?? $order['order_status'];
            $new_payment_status = $_POST['payment_status'] ?? $order['payment_status'];
            
            // Logic kiểm tra khóa đơn hàng
            $is_currently_locked = ($order['order_status'] === 'delivered' || $order['order_status'] === 'canceled') && 
                                   ($order['payment_status'] === 'paid' || $order['payment_status'] === 'refunded');

            $status_order = [
                'pending'    => 1,
                'processing' => 2,
                'shipped'    => 3,
                'delivered'  => 4,
                'canceled'   => 5
            ];

            if ($is_currently_locked) {
                $error = "Đơn hàng này đã hoàn tất và được khóa, không thể chỉnh sửa thêm.";
            } 
            // Kiểm tra không cho phép chuyển ngược trạng thái giao hàng
            elseif (isset($_POST['order_status']) && $status_order[$new_order_status] < $status_order[$order['order_status']]) {
                $error = "Không thể chuyển ngược trạng thái đơn hàng về bước trước đó.";
            }
            else {
                if ($this->orderModel->updateStatus($id, $new_order_status, $new_payment_status)) {
                    header("Location: ?act=admin-order-detail&id=$id&success=1");
                    exit();
                }
            }
        }
        require_once './views/orders/admin_detail.php';
    }
}