<?php
// Tính toán logic khóa đơn hàng ngay tại View để hiển thị UI
$is_locked = ($order['order_status'] == 'delivered' || $order['order_status'] == 'canceled') && 
             ($order['payment_status'] == 'paid' || $order['payment_status'] == 'refunded');

$status_map = [
    'pending'    => ['name' => 'Chờ xác nhận', 'level' => 1],
    'processing' => ['name' => 'Đang xử lý', 'level' => 2],
    'shipped'    => ['name' => 'Đang giao', 'level' => 3],
    'delivered'  => ['name' => 'Đã giao hàng', 'level' => 4],
    'canceled'   => ['name' => 'Đã hủy đơn', 'level' => 5]
];
$current_level = $status_map[$order['order_status']]['level'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?= $order['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .info-label { font-weight: 600; color: #6c757d; width: 130px; display: inline-block; }
    </style>
</head>
<body>
    <?php require_once './views/components/admin_navbar.php'; ?>

    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-box me-2 text-primary"></i>Đơn hàng #<?= $order['id'] ?></h3>
            <a href="?act=admin-orders" class="btn btn-outline-secondary"><i class="fas fa-undo me-1"></i> Trở về</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Cập nhật dữ liệu thành công!</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3 fw-bold">Thông tin nhận hàng</h5>
                        <p><span class="info-label">Người nhận:</span> <?= htmlspecialchars($order['full_name']) ?></p>
                        <p><span class="info-label">Địa chỉ:</span> <?= htmlspecialchars($order['shipping_address']) ?></p>
                        <p><span class="info-label">Hình thức:</span> <span class="badge bg-info"><?= $order['payment_method'] ?></span></p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orderItems as $item): ?>
                                <tr>
                                    <td class="ps-4"><?= htmlspecialchars($item['name']) ?></td>
                                    <td class="text-center">x<?= $item['quantity'] ?></td>
                                    <td class="text-end pe-4"><?= number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-end fw-bold py-3">TỔNG CỘNG:</td>
                                    <td class="text-end pe-4 fw-bold text-danger py-3 fs-5"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header fw-bold">TRẠNG THÁI HỆ THỐNG</div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">TRẠNG THÁI GIAO HÀNG</label>
                                <select name="order_status" class="form-select border-primary" <?= $is_locked ? 'disabled' : '' ?>>
                                    <?php foreach ($status_map as $key => $status): 
                                        $disabled = ($status['level'] < $current_level || ($current_level >= 4 && $key != $order['order_status'])) ? 'disabled' : '';
                                        if ($key == $order['order_status']) $disabled = ''; 
                                    ?>
                                        <option value="<?= $key ?>" <?= ($order['order_status'] == $key) ? 'selected' : '' ?> <?= $disabled ?>>
                                            <?= $status['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">TRẠNG THÁI THANH TOÁN</label>
                                <select name="payment_status" class="form-select border-primary" <?= $is_locked ? 'disabled' : '' ?>>
                                    <option value="unpaid" <?= $order['payment_status'] == 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
                                    <option value="paid" <?= $order['payment_status'] == 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
                                    <option value="refunded" <?= $order['payment_status'] == 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền</option>
                                </select>
                            </div>

                            <?php if (!$is_locked): ?>
                                <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                                    <i class="fas fa-save me-2"></i> CẬP NHẬT ĐƠN HÀNG
                                </button>
                            <?php else: ?>
                                <div class="alert alert-secondary text-center py-2 mb-0">
                                    <i class="fas fa-lock me-2"></i> ĐƠN HÀNG ĐÃ KHÓA
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                
                <?php if ($order['order_status'] == 'delivered' && $order['payment_status'] == 'unpaid'): ?>
                    <div class="alert alert-warning mt-3 small">
                        <i class="fas fa-exclamation-circle me-1"></i> Đơn hàng đã giao nhưng chưa thu tiền. Vui lòng cập nhật trạng thái thanh toán để khóa đơn.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>