<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 10px; }
        .card-header { border-radius: 10px 10px 0 0 !important; }
        .form-label { color: #495057; }
        .btn-primary { background-color: #0d6efd; border: none; }
        .btn-primary:hover { background-color: #0b5ed7; }
    </style>
</head>
<body>
    <?php require_once './views/components/admin_navbar.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="?act=admin-users" class="text-decoration-none">Quản lý người dùng</a></li>
                        <li class="breadcrumb-item active">Chỉnh sửa tài khoản</li>
                    </ol>
                </nav>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-user-edit me-2"></i>Chỉnh sửa: <?= htmlspecialchars($user['full_name']) ?>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="?act=admin-user-edit&id=<?= $user['id'] ?>" method="POST">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Email (Không thể sửa)</label>
                                    <input type="email\" class="form-control bg-light" value="<?= $user['email'] ?>" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Họ và tên</label>
                                    <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Số điện thoại</label>
                                    <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Vai trò hệ thống</label>
                                    <select class="form-select" name="role">
                                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>Khách hàng (User)</option>
                                        <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Nhân viên (Staff)</option>
                                        
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top mt-2">
                                <a href="?act=admin-users" class="btn btn-outline-secondary px-4">
                                    <i class=\"fas fa-arrow-left me-1\"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class=\"fas fa-save me-1\"></i> Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted small">ID Người dùng: #<?= $user['id'] ?></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>