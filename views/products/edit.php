<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <?php include './views/components/admin_navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="?act=admin-product-edit&id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required 
                                       placeholder="Nhập tên sản phẩm..." value="<?= htmlspecialchars($product['name']) ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                                    <select class="form-select" name="category_id" required>
                                        <option value="">-- Chọn danh mục --</option>
                                        <?php if (!empty($categories)): ?>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>" 
                                                    <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($cat['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Thương hiệu <span class="text-danger">*</span></label>
                                    <select class="form-select" name="brand" required>
                                        <option value="">-- Chọn hoặc nhập thương hiệu --</option>
                                        <?php if (!empty($brands)): ?>
                                            <?php foreach ($brands as $brand): ?>
                                                <option value="<?= htmlspecialchars($brand['brand']) ?>" 
                                                    <?= (isset($product['brand']) && $product['brand'] == $brand['brand']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($brand['brand']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <small class="form-text d-block mt-1 text-muted">
                                        <i class="fas fa-info-circle"></i> Hoặc <a href="#" class="add-brand-link">thêm thương hiệu mới</a>
                                    </small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tóm tắt</label>
                                <textarea class="form-control" name="summary" rows="2" 
                                          placeholder="Mô tả ngắn gọn sản phẩm..."><?= htmlspecialchars($product['summary'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mô tả chi tiết</label>
                                <textarea class="form-control" name="description" rows="3" 
                                          placeholder="Mô tả chi tiết sản phẩm..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Thông số kỹ thuật</label>
                                <textarea class="form-control" name="specifications" rows="3" 
                                          placeholder="VD: CPU, RAM, ROM, Màu sắc, Kích thước..."><?= htmlspecialchars($product['specifications'] ?? '') ?></textarea>
                            </div>

                            <div class="card bg-light mb-4">
                                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-layer-group me-2"></i>Thông tin biến thể (Variant)</h6>
                                    <a href="?act=admin-variant-create&product_id=<?= $product['id'] ?>" class="btn btn-sm btn-success">
                                        <i class="fas fa-plus me-1"></i> Thêm biến thể
                                    </a>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($variants)): ?>
                                        <?php foreach ($variants as $variant): ?>
                                            <form method="POST" action="?act=admin-variant-update-inline" enctype="multipart/form-data" class="variant-form">
                                                <input type="hidden" name="variant_id" value="<?= htmlspecialchars($variant['id']) ?>">
                                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                                                
                                                <div class="border p-3 rounded mb-3 bg-white position-relative">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-bold">SKU <span class="text-muted">(không thể sửa)</span></label>
                                                            <input type="text" class="form-control" value="<?= htmlspecialchars($variant['sku'] ?? '') ?>" readonly>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-bold">Giá (đ) <span class="text-danger">*</span></label>
                                                            <input type="number" class="form-control" name="price" required min="0" step="0.01" value="<?= htmlspecialchars($variant['price'] ?? 0) ?>">
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-bold">Số lượng kho <span class="text-danger">*</span></label>
                                                            <input type="number" class="form-control" name="stock_quantity" required min="0" value="<?= htmlspecialchars($variant['stock_quantity'] ?? 0) ?>">
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-bold">Ảnh</label>
                                                            <?php if ($variant['image_url']): ?>
                                                                <img src="./uploads/<?= htmlspecialchars($variant['image_url']) ?>" alt="Variant" width="80" class="rounded border d-block" style="object-fit: cover; height: 80px; margin-bottom: 8px;">
                                                            <?php else: ?>
                                                                <span class="text-muted d-block mb-2"><i class="fas fa-image me-1"></i> Không có ảnh</span>
                                                            <?php endif; ?>
                                                            <input type="file" class="form-control form-control-sm" name="image" accept="image/*">
                                                            <small class="text-muted">Để thay đổi ảnh, chọn file mới</small>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="btn-group">
                                                                <button type="submit" class="btn btn-sm btn-success">
                                                                    <i class="fas fa-save me-1"></i> Lưu
                                                                </button>
                                                                <a href="?act=admin-variant-delete&id=<?= $variant['id'] ?>" class="btn btn-sm btn-danger"
                                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa biến thể này?')">
                                                                    <i class="fas fa-trash me-1"></i> Xóa
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted"><i class="fas fa-info-circle me-1"></i>Chưa có biến thể nào</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top">
                                <a href="?act=admin-products" class="btn btn-outline-secondary px-4">Hủy bỏ</a>
                                <button type="submit" class="btn btn-warning px-4">Cập nhật sản phẩm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview ảnh trước khi upload
        document.getElementById('image').addEventListener('change', function() {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<strong>Ảnh mới:</strong><br><img src="' + e.target.result + '" style="max-width: 200px; height: auto; border-radius: 8px; margin-top: 8px;" alt="Preview">';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Cho phép nhập thương hiệu mới
        const addBrandLink = document.querySelector('.add-brand-link');
        if (addBrandLink) {
            addBrandLink.addEventListener('click', function(e) {
                e.preventDefault();
                const newBrand = prompt('Nhập tên thương hiệu mới:');
                if (newBrand && newBrand.trim()) {
                    const brandSelect = document.querySelector('select[name="brand"]');
                    // Tạo option mới
                    const newOption = document.createElement('option');
                    newOption.value = newBrand.trim();
                    newOption.text = newBrand.trim();
                    newOption.selected = true;
                    brandSelect.appendChild(newOption);
                }
            });
        }

        // Auto-save variants khi blur khỏi input
        document.querySelectorAll('.variant-form input[name="price"], .variant-form input[name="stock_quantity"]').forEach(input => {
            input.addEventListener('blur', function() {
                const form = this.closest('.variant-form');
                // Có thể auto-save ở đây bằng AJAX nếu muốn
                // Hiện tại để người dùng nhấn "Lưu" để có control tốt hơn
            });
        });
    </script>
