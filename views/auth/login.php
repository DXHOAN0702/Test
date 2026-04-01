<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg login-card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-primary">ĐĂNG NHẬP</h3>
                        <p class="text-muted small">Chào mừng bạn quay trở lại!</p>
                    </div>

                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="alert alert-info text-center">
                            Bạn đã đăng nhập với tên: <strong><?= $_SESSION['user']['full_name'] ?></strong>
                            <div class="mt-3 d-grid gap-2">
                                <a href="<?= BASE_URL ?>" class="btn btn-outline-primary btn-sm">Về trang chủ</a>
                                <a href="?act=logout" class="btn btn-link btn-sm text-danger">Đăng xuất</a>
                            </div>
                        </div>
                    <?php else: ?>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger py-2">
                                <i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?>
                            </div>
                        <?php endif; ?>

                        <form action="?act=login" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Mật khẩu</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow">ĐĂNG NHẬP</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Chưa có tài khoản? </span>
                            <a href="?act=register" class="text-decoration-none fw-bold small">Đăng ký ngay</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>" class="text-muted text-decoration-none small">
                    <i class="fas fa-arrow-left"></i> Quay lại cửa hàng
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>