<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <?php include './views/components/admin_navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Thêm sản phẩm mới</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="?act=admin-product-create" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required 
                                       placeholder="Nhập tên sản phẩm..." value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                                    <select class="form-select" name="category_id" required>
                                        <option value="">-- Chọn danh mục --</option>
                                        <?php if (!empty($categories)): ?>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>" 
                                                    <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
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
                                                    <?= (isset($_POST['brand']) && $_POST['brand'] == $brand['brand']) ? 'selected' : '' ?>>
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
                                          placeholder="Mô tả ngắn gọn sản phẩm..."><?= isset($_POST['summary']) ? htmlspecialchars($_POST['summary']) : '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mô tả chi tiết</label>
                                <textarea class="form-control" name="description" rows="3" 
                                          placeholder="Mô tả chi tiết sản phẩm..."><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Thông số kỹ thuật</label>
                                <textarea class="form-control" name="specifications" rows="3" 
                                          placeholder="VD: CPU, RAM, ROM, Màu sắc, Kích thước..."><?= isset($_POST['specifications']) ? htmlspecialchars($_POST['specifications']) : '' ?></textarea>
                            </div>

                            <div class="card bg-light mb-4">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="fas fa-layer-group me-2"></i>Thông tin biến thể (Variant)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">SKU <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="sku" required 
                                                   placeholder="VD: PROD-001" value="<?= isset($_POST['sku']) ? htmlspecialchars($_POST['sku']) : '' ?>">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Giá (đ) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="price" required min="0" 
                                                   placeholder="0" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '0' ?>">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Số lượng kho <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="stock_quantity" required min="0"
                                                   placeholder="0" value="<?= isset($_POST['stock_quantity']) ? htmlspecialchars($_POST['stock_quantity']) : '0' ?>">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Ảnh sản phẩm</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="image" id="image" accept="image/*">
                                                <small class="form-text d-block mt-1 text-muted">
                                                    Định dạng: JPG, PNG, GIF, WEBP (tối đa 5MB)
                                                </small>
                                            </div>
                                            <div id="imagePreview" class="mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top">
                                <a href="?act=admin-products" class="btn btn-outline-secondary px-4">Hủy bỏ</a>
                                <button type="submit" class="btn btn-success px-4">Lưu sản phẩm</button>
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
                    preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 200px; height: auto; border-radius: 8px;" alt="Preview">';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Cho phép nhập thương hiệu mới
        document.querySelector('.add-brand-link').addEventListener('click', function(e) {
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
    </script>
</body>
</html>
