<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table thead th { background-color: #f1f3f5; border-bottom: 2px solid #dee2e6; color: #495057; }
        .badge-role { font-size: 0.85rem; padding: 0.5em 0.8em; }
    </style>
</head>
<body>
    <?php require_once './views/components/admin_navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-dark"><i class="fas fa-users-cog me-2"></i>Quản lý người dùng</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="?act=admin-categories" class="text-decoration-none">Admin</a></li>
                        <li class="breadcrumb-item active">Danh sách người dùng</li>
                    </ol>
                </nav>
            </div>
            </div>

        <div class="table-container shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">ID</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th width="150">Vai trò</th>
                            <th width="180" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td class="fw-bold">#<?= $u['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                    </div>
                                    <?= htmlspecialchars($u['full_name']) ?>
                                </div>
                            </td>
                            <td><span class="text-muted"><?= $u['email'] ?></span></td>
                            <td><?= $u['phone'] ?: '<i class="text-light">Chưa cập nhật</i>' ?></td>
                            <td>
                                <?php 
                                    $badgeClass = 'bg-info';
                                    $roleName = $u['role'];
                                    if($u['role'] == 'admin') $badgeClass = 'bg-danger';
                                    if($u['role'] == 'staff') $badgeClass = 'bg-warning text-dark';
                                ?>
                                <span class="badge rounded-pill badge-role <?= $badgeClass ?>">
                                    <?= ucfirst($roleName) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="?act=admin-user-edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <a href="?act=admin-user-delete&id=<?= $u['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')"
                                   title="Xóa tài khoản">
                                    <i class="fas fa-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (empty($users)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-user-slash fa-3x text-light mb-3"></i>
                    <p class="text-muted">Không tìm thấy người dùng nào trong hệ thống.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>