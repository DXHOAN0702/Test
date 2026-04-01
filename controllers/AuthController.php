<?php
class AuthController {
    public $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = $_POST['full_name']; 
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                $error = "Mật khẩu nhập lại không khớp!";
                require_once './views/auth/register.php';
                return;
            }

            if ($this->userModel->register($full_name, $email, $password, $phone)) {
                header('Location: ?act=login');
                exit();
            } else {
                $error = "Đăng ký thất bại!";
            }
        }
        require_once './views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                // SỬA TẠI ĐÂY: Lưu toàn bộ mảng $user để có thông tin 'role'
                $_SESSION['user'] = $user; 
                header('Location: ' . BASE_URL);
                exit();
            } else {
                $error = "Email hoặc mật khẩu không đúng!";
            }
        }
        require_once './views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ?act=login');
        exit();
    }

    // --- CÁC HÀM QUẢN TRỊ (ADMIN) ---

    public function adminIndex() {
        $this->checkAdmin(); 
        // Phải gọi qua $this->userModel
        $users = $this->userModel->getAllUsers();
        require_once './views/auth/admin_list.php';
    }

    public function adminEdit() {
        $this->checkAdmin();
        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: ?act=admin-users'); exit(); }

        $user = $this->userModel->getUserById($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = $_POST['full_name'];
            $phone = $_POST['phone'];
            $role = $_POST['role'];
            
            if ($this->userModel->update($id, $full_name, $phone, $role)) {
                header('Location: ?act=admin-users');
                exit();
            }
        }
        require_once './views/auth/admin_edit.php';
    }

    public function adminDelete() {
        $this->checkAdmin();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->userModel->delete($id);
        }
        header('Location: ?act=admin-users');
        exit();
    }

    private function checkAdmin() {
        // Đã vô hiệu hóa theo ý bạn để vào thẳng trang quản lý
        /*
        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'staff')) {
            header('Location: ?act=login');
            exit();
        }
        */
    }
}