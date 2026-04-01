<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <?php include './views/components/admin_navbar.php'; ?>

    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-boxes me-2"></i>Quản lý sản phẩm</h5>
                <a href="?act=admin-product-create" class="btn btn-success">
                    <i class="fas fa-plus-circle me-1"></i> Thêm sản phẩm
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">ID</th>
                                <th width="3%" class="text-center">Ảnh</th>
                                <th width="20%">Tên sản phẩm</th>
                                <th width="15%">Danh mục</th>
                                <th width="12%">Giá</th>
                                <th width="15%">Trạng thái</th>
                                <th width="15%" class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product) : ?>
                                <tr>
                                    <td><?= $product['id'] ?></td>
                                    <td class="text-center">
                                        <?php if ($product['image_url']): ?>
                                            <img src="./uploads/<?= htmlspecialchars($product['image_url']) ?>" 
                                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                                 width="40" height="40" class="rounded" style="object-fit: cover;">
                                        <?php else: ?>
                                            <i class="fas fa-image text-muted"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= htmlspecialchars($product['name']) ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></span>
                                    </td>
                                    <td class="text-success fw-bold">
                                        <?= number_format($product['price'] ?? 0, 0, ',', '.') ?> đ
                                    </td>
                                    <td class="text-center">
                                        <?php if ($product['stock_quantity'] > 0): ?>
                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Có hàng (<?= $product['stock_quantity'] ?>)</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Hết hàng</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="?act=admin-product-edit&id=<?= $product['id'] ?>" 
                                               class="btn btn-sm btn-outline-warning" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?act=admin-product-delete&id=<?= $product['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                        Chưa có sản phẩm nào. <a href="?act=admin-product-create">Thêm sản phẩm mới</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
