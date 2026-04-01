<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Homey Candle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        
        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        
        .product-img {
            height: 250px;
            object-fit: cover;
            background-color: #e9ecef;
            transition: transform 0.3s ease;
        }
        
        .product-name {
            font-size: 0.95rem;
            font-weight: 600;
            height: 2.6rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: #333;
            text-decoration: none !important;
            transition: color 0.3s;
        }
        
        .product-name:hover {
            color: #0d6efd;
        }
        
        .product-price {
            color: #ee4d2d;
            font-size: 1.3rem;
            font-weight: bold;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: bold;
            color: #333;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
        }
        
        .card-footer {
            flex-grow: 1;
            display: flex;
            align-items: flex-end;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.4rem 0.6rem;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php include('./views/components/navbar.php'); ?>

    <header class="bg-dark py-5 mb-5 text-white text-center" 
        style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
               url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&q=80&w=1600') center/cover;">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Đồ Gia Dụng HDT</h1>
            <p class="lead fw-normal text-white-50 mb-4">Nâng tầm tiện nghi cho không gian sống hiện đại của bạn</p>
            
        </div>
    </div>
</header>

    <div class="container px-4 px-lg-5 mt-5">
        <h3 class="section-title text-uppercase">Sản phẩm mới nhất</h3>
        
        <div class="row gx-4 gy-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
            <?php if (!empty($top5ProductLatest)): ?>
                <?php foreach ($top5ProductLatest as $product) : ?>
                <div class="col">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="position-relative overflow-hidden bg-light">
                            <div class="badge bg-danger text-white position-absolute" style="top: 0.75rem; right: 0.75rem; z-index: 10;">
                                <i class="fas fa-fire me-1"></i>New
                            </div>
                            
                            <?php if (!empty($product['image_url'])): ?>
                                <img class="card-img-top product-img" src="./uploads/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                            <?php else: ?>
                                <img class="card-img-top product-img" src="https://via.placeholder.com/300x300?text=<?= urlencode($product['name']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                            <?php endif; ?>
                            
                            <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-75 text-white text-center d-none d-hover" style="transition: all 0.3s;">
                                <small><i class="fas fa-cube me-1"></i><?= htmlspecialchars($product['category_name'] ?? 'Không xác định') ?></small>
                            </div>
                        </div>
                        
                        <div class="card-body p-3">
                            <h6 class="product-name mb-2">
                                <?= htmlspecialchars($product['name']) ?>
                            </h6>
                            
                            <p class="mb-2" style="font-size: 0.85rem; color: #666;">
                                <i class="fas fa-tag me-1 text-muted"></i>
                                <span class="badge bg-light text-dark"><?= htmlspecialchars($product['brand'] ?? 'N/A') ?></span>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price">
                                    <?= isset($product['price']) && $product['price'] > 0 
                                        ? number_format($product['price'], 0, ',', '.') . 'đ' 
                                        : 'Liên hệ' ?>
                                </span>
                                <div class="small">
                                    <?php 
                                        $stock = (int)($product['stock_quantity'] ?? 0);
                                        if ($stock > 10): 
                                    ?>
                                        <span class="badge bg-success">Còn hàng</span>
                                    <?php elseif ($stock > 0): ?>
                                        <span class="badge bg-warning">Sắp hết</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Hết hàng</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($product['summary'])): ?>
                                <p class="small text-muted mb-3" style="font-size: 0.8rem; min-height: 1.5rem;">
                                    <?= substr(htmlspecialchars($product['summary']), 0, 50) ?>...
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-footer p-3 pt-0 border-top-0 bg-transparent">
                            <div class="d-grid gap-2">
                                <a class="btn btn-primary btn-sm" href="?act=product-detail&id=<?= $product['id'] ?>" title="Xem chi tiết">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </a>
                                <?php if ((int)($product['stock_quantity'] ?? 0) > 0): ?>
                                    <a class="btn btn-outline-primary btn-sm" href="?act=product-detail&id=<?= $product['id'] ?>" title="Mua ngay">
                                        <i class="fas fa-shopping-cart me-1"></i>Mua ngay
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm" disabled title="Hết hàng">
                                        <i class="fas fa-ban me-1"></i>Hết hàng
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Đang cập nhật sản phẩm...</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="py-5 bg-dark mt-5">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; HĐT 2026</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>