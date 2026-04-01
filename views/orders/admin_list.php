<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; border-radius: 10px; padding: 20px; }
        .table thead th { background-color: #f1f3f5; border-bottom: 2px solid #dee2e6; color: #495057; }
    </style>
</head>
<body>
    <?php require_once './views/components/admin_navbar.php'; ?>

    <div class="container mt-4">
        <div class="mb-3">
            <h3 class="fw-bold text-dark"><i class="fas fa-shopping-bag me-2"></i>Quản lý đơn hàng</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="?act=admin-categories" class="text-decoration-none">Admin</a></li>
                    <li class="breadcrumb-item active">Danh sách đơn hàng</li>
                </ol>
            </nav>
        </div>

        <div class="table-container shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái hàng</th>
                            <th>Thanh toán</th>
                            <th width="120" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td class="fw-bold text-primary">#<?= $order['id'] ?></td>
                            <td>
                                <div><strong><?= htmlspecialchars($order['full_name']) ?></strong></div>
                                <small class="text-muted"><?= $order['phone'] ?></small>
                            </td>
                            <td class="fw-bold text-danger"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <?php 
                                    $statusLabels = [
                                        'pending' => ['bg-warning text-dark', 'Chờ xác nhận'],
                                        'processing' => ['bg-info text-white', 'Đang xử lý'],
                                        'shipped' => ['bg-primary text-white', 'Đang giao'],
                                        'delivered' => ['bg-success text-white', 'Đã giao'],
                                        'canceled' => ['bg-danger text-white', 'Đã hủy']
                                    ];
                                    $currentStatus = $statusLabels[$order['order_status']] ?? ['bg-secondary', $order['order_status']];
                                ?>
                                <span class="badge <?= $currentStatus[0] ?>"><?= $currentStatus[1] ?></span>
                            </td>
                            <td>
                                <span class="badge border text-dark <?= $order['payment_status'] === 'paid' ? 'bg-light' : '' ?>">
                                    <?= $order['payment_status'] === 'paid' ? '<i class="fas fa-check-circle text-success me-1"></i> Đã trả' : 'Chưa trả' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="?act=admin-order-detail&id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> Xem
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>