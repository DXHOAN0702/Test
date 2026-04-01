<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Đồ Gia Dụng HDT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .product-detail-img { max-height: 500px; object-fit: cover; border-radius: 12px; }
        .variant-badge { padding: 8px 12px; border-radius: 6px; margin-right: 10px; margin-bottom: 10px; }
        .variant-item { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .variant-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <?php include './views/components/navbar.php'; ?>

    <div class="container px-4 px-lg-5 my-5">
        <div class="row">
            <!-- Ảnh sản phẩm -->
            <div class="col-md-5 mb-4">
                <?php if (!empty($variants) && !empty($variants[0]['image_url'])): ?>
                    <img src="./uploads/<?= htmlspecialchars($variants[0]['image_url']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>" 
                         class="img-fluid product-detail-img">
                <?php else: ?>
                    <div class="bg-light rounded-3 p-5 text-center" style="height: 400px; display: flex; align-items: center; justify-content: center;">
                        <div>
                            <i class="fas fa-box fa-5x text-muted mb-3"></i>
                            <p class="text-muted">Không có ảnh sản phẩm</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-7">
                <h1 class="mb-3 fw-bold"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary me-2"><?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại') ?></span>
                    <span class="badge bg-secondary"><?= htmlspecialchars($product['brand'] ?? 'N/A') ?></span>
                </div>

                <?php if (!empty($product['summary'])): ?>
                    <p class="lead text-muted mb-4"><?= htmlspecialchars($product['summary']) ?></p>
                <?php endif; ?>

                <!-- Giá và tình trạng -->
                <div class="mb-4 p-3 bg-light rounded-3">
                    <?php if (!empty($variants)): ?>
                        <div class="h4 text-danger fw-bold mb-2">
                            Giá: <?= number_format($variants[0]['price'], 0, ',', '.') ?>đ
                        </div>
                        <div>
                            <?php 
                                $stock = (int)($variants[0]['stock_quantity'] ?? 0);
                                if ($stock > 10): 
                            ?>
                                <span class="badge bg-success">Còn <?= $stock ?> sản phẩm</span>
                            <?php elseif ($stock > 0): ?>
                                <span class="badge bg-warning">Sắp hết (<?= $stock ?> sản phẩm)</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Hết hàng</span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted"><i class="fas fa-info-circle me-2"></i>Chưa có biến thể</p>
                    <?php endif; ?>
                </div>

                <!-- Nút hành động -->
                <div class="d-flex gap-2 mb-4">
                    <?php if (!empty($variants) && (int)($variants[0]['stock_quantity'] ?? 0) > 0): ?>
                        <a href="?act=/" class="btn btn-primary btn-lg flex-fill">
                            <i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg flex-fill" disabled>
                            <i class="fas fa-ban me-2"></i> Hết hàng
                        </button>
                    <?php endif; ?>
                    <a href="?act=/" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Quay lại
                    </a>
                </div>

                <!-- Mô tả sản phẩm -->
                <?php if (!empty($product['description'])): ?>
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2">Mô tả sản phẩm</h5>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Thông số kỹ thuật -->
                <?php if (!empty($product['specifications'])): ?>
                    <div>
                        <h5 class="fw-bold mb-2">Thông số kỹ thuật</h5>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($product['specifications'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Danh sách biến thể -->
        <?php if (!empty($variants) && count($variants) > 1): ?>
            <hr class="my-5">
            <div class="row">
                <div class="col-12">
                    <h4 class="fw-bold mb-4"><i class="fas fa-layer-group me-2"></i>Các phiên bản sản phẩm</h4>
                    
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                        <?php foreach ($variants as $variant): ?>
                            <div class="col">
                                <div class="variant-item">
                                    <?php if (!empty($variant['image_url'])): ?>
                                        <img src="./uploads/<?= htmlspecialchars($variant['image_url']) ?>" 
                                             alt="Variant" 
                                             style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                                    <?php endif; ?>
                                    
                                    <div class="mb-2">
                                        <span class="badge bg-info">SKU: <?= htmlspecialchars($variant['sku']) ?></span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <strong class="text-danger"><?= number_format($variant['price'], 0, ',', '.') ?>đ</strong>
                                    </div>
                                    
                                    <div class="small text-muted mb-3">
                                        <?php 
                                            $vstock = (int)($variant['stock_quantity'] ?? 0);
                                            if ($vstock > 10): 
                                        ?>
                                            Còn hàng (<?= $vstock ?>)
                                        <?php elseif ($vstock > 0): ?>
                                            Sắp hết (<?= $vstock ?>)
                                        <?php else: ?>
                                            Hết hàng
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include './views/components/navbar.php'; ?>
    <footer class="py-5 bg-dark mt-5">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; HĐT 2026</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
