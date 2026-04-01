<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm biến thể sản phẩm</title>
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
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Thêm biến thể sản phẩm mới</h5>
                        <small class="d-block mt-1">Sản phẩm: <?= htmlspecialchars($product['name']) ?></small>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="?act=admin-variant-create&product_id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">SKU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="sku" required
                                           placeholder="VD: PROD-001" value="<?= isset($_POST['sku']) ? htmlspecialchars($_POST['sku']) : '' ?>">
                                    <small class="text-muted">Mã định danh duy nhất cho biến thể này</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Giá (đ) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="price" required min="0" step="0.01"
                                           placeholder="0" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '0' ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Số lượng kho <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="stock_quantity" required min="0"
                                       placeholder="0" value="<?= isset($_POST['stock_quantity']) ? htmlspecialchars($_POST['stock_quantity']) : '0' ?>">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Ảnh sản phẩm</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="image" id="image" accept="image/*">
                                    <small class="form-text d-block mt-1 text-muted">
                                        Định dạng: JPG, PNG, GIF, WEBP (tối đa 5MB)
                                    </small>
                                </div>
                                <div id="imagePreview" class="mt-2"></div>
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top">
                                <a href="?act=admin-product-edit&id=<?= $product['id'] ?>" class="btn btn-outline-secondary px-4">Hủy bỏ</a>
                                <button type="submit" class="btn btn-success px-4">Thêm biến thể</button>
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
    </script>
</body>
</html>
