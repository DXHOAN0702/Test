<?php
class ProductController
{
    public $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = $this->productModel->getAll();
        require_once './views/products/index.php';
    }

    // Xử lý thêm mới sản phẩm
    public function create()
    {
        $categories = $this->productModel->getCategories();
        $brands = $this->productModel->getBrands();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $brand = $_POST['brand'] ?? '';
            $summary = $_POST['summary'] ?? '';
            $description = $_POST['description'] ?? '';
            $specifications = $_POST['specifications'] ?? '';
            $sku = $_POST['sku'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock_quantity = $_POST['stock_quantity'] ?? 0;
            $image = null;
            $error = '';

            // Xử lý upload ảnh
            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadImage($_FILES['image']);
                if (!$image) {
                    $error = "Lỗi: Upload ảnh thất bại!";
                }
            }

            if (empty($error)) {
                try {
                    // Thêm product
                    $check = $this->productModel->insert($name, $category_id, $brand, $summary, $description, $specifications);
                    if ($check) {
                        // Lấy ID sản phẩm vừa thêm
                        $product_id = $this->productModel->getLastInsertId();
                        
                        // Thêm variant
                        $this->productModel->insertVariant($product_id, $sku, $price, $stock_quantity, $image);
                        
                        header('Location: ?act=admin-products');
                        exit();
                    }
                } catch (PDOException $e) {
                    $error = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
                }
            }
        }

        require_once './views/products/create.php';
    }

    // Xử lý xóa sản phẩm
    public function destroy()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->productModel->delete($id)) {
            header('Location: ?act=admin-products');
            exit();
        }
    }

    // Xử lý chỉnh sửa sản phẩm
    public function edit()
    {
        $id = $_GET['id'] ?? null;
        $product = $this->productModel->find($id);
        $categories = $this->productModel->getCategories();
        $brands = $this->productModel->getBrands();
        $variants = $this->productModel->getVariants($id);

        if (!$product) {
            echo "Sản phẩm không tồn tại";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $brand = $_POST['brand'] ?? '';
            $summary = $_POST['summary'] ?? '';
            $description = $_POST['description'] ?? '';
            $specifications = $_POST['specifications'] ?? '';
            $error = '';

            try {
                if ($this->productModel->update($id, $name, $category_id, $brand, $summary, $description, $specifications)) {
                    header('Location: ?act=admin-products');
                    exit();
                }
            } catch (PDOException $e) {
                $error = "Lỗi: " . $e->getMessage();
            }
        }

        require_once './views/products/edit.php';
    }

    // Xử lý chỉnh sửa biến thể sản phẩm
    public function editVariant()
    {
        $variant_id = $_GET['id'] ?? null;
        $variant = $this->productModel->findVariant($variant_id);

        if (!$variant) {
            echo "Biến thể không tồn tại";
            exit();
        }

        $product = $this->productModel->find($variant['product_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $price = $_POST['price'] ?? 0;
            $stock_quantity = $_POST['stock_quantity'] ?? 0;
            $image = null;
            $error = '';

            // Xử lý upload ảnh mới
            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadImage($_FILES['image']);
                if (!$image) {
                    $error = "Lỗi: Upload ảnh thất bại!";
                } else {
                    // Xóa ảnh cũ
                    if ($variant['image_url'] && file_exists('./uploads/' . $variant['image_url'])) {
                        unlink('./uploads/' . $variant['image_url']);
                    }
                }
            }

            if (empty($error)) {
                try {
                    if ($this->productModel->updateVariant($variant_id, $variant['sku'], $price, $stock_quantity, $image)) {
                        $_SESSION['success'] = "Cập nhật biến thể thành công!";
                        header('Location: ?act=admin-product-edit&id=' . $variant['product_id']);
                        exit();
                    }
                } catch (PDOException $e) {
                    $error = "Lỗi: " . $e->getMessage();
                }
            }
        }

        require_once './views/products/edit_variant.php';
    }

    // Xử lý xóa biến thể sản phẩm
    public function deleteVariant()
    {
        $variant_id = $_GET['id'] ?? null;
        $variant = $this->productModel->findVariant($variant_id);

        if (!$variant) {
            $_SESSION['error'] = "Biến thể không tồn tại";
            exit();
        }

        if ($this->productModel->deleteVariant($variant_id)) {
            $_SESSION['success'] = "Xóa biến thể thành công!";
            header('Location: ?act=admin-product-edit&id=' . $variant['product_id']);
            exit();
        } else {
            $_SESSION['error'] = "Xóa biến thể thất bại!";
            header('Location: ?act=admin-product-edit&id=' . $variant['product_id']);
            exit();
        }
    }

    // Xử lý cập nhật biến thể inline (không sang trang khác)
    public function updateVariantInline()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $variant_id = $_POST['variant_id'] ?? null;
            $price = $_POST['price'] ?? 0;
            $stock_quantity = $_POST['stock_quantity'] ?? 0;
            $product_id = $_POST['product_id'] ?? null;

            if ($variant_id && $product_id) {
                $variant = $this->productModel->findVariant($variant_id);

                if ($variant) {
                    try {
                        // Xử lý upload ảnh mới nếu có
                        $image_filename = null;
                        if (!empty($_FILES['image']['name'])) {
                            $image_filename = $this->uploadImage($_FILES['image']);
                            if (!$image_filename) {
                                $_SESSION['error'] = "Upload ảnh thất bại!";
                                header('Location: ?act=admin-product-edit&id=' . $product_id);
                                exit();
                            }
                            // Xóa ảnh cũ
                            if ($variant['image_url'] && file_exists('./uploads/' . $variant['image_url'])) {
                                unlink('./uploads/' . $variant['image_url']);
                            }
                        }

                        // Update variant
                        if ($this->productModel->updateVariant($variant_id, $variant['sku'], $price, $stock_quantity, $image_filename)) {
                            $_SESSION['success'] = "Cập nhật biến thể thành công!";
                        } else {
                            $_SESSION['error'] = "Cập nhật biến thể thất bại!";
                        }
                    } catch (PDOException $e) {
                        $_SESSION['error'] = "Lỗi: " . $e->getMessage();
                    }
                } else {
                    $_SESSION['error'] = "Biến thể không tồn tại";
                }
            }

            header('Location: ?act=admin-product-edit&id=' . $product_id);
            exit();
        }
    }

    // Xử lý thêm biến thể mới
    public function createVariant()
    {
        $product_id = $_GET['product_id'] ?? null;
        $product = $this->productModel->find($product_id);

        if (!$product) {
            echo "Sản phẩm không tồn tại";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sku = $_POST['sku'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock_quantity = $_POST['stock_quantity'] ?? 0;
            $image = null;
            $error = '';

            // Xử lý upload ảnh
            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadImage($_FILES['image']);
                if (!$image) {
                    $error = "Lỗi: Upload ảnh thất bại!";
                }
            }

            if (empty($error)) {
                try {
                    if ($this->productModel->insertVariant($product_id, $sku, $price, $stock_quantity, $image)) {
                        $_SESSION['success'] = "Thêm biến thể thành công!";
                        header('Location: ?act=admin-product-edit&id=' . $product_id);
                        exit();
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $error = "Lỗi: SKU '{$sku}' đã tồn tại!";
                    } else {
                        $error = "Lỗi: " . $e->getMessage();
                    }
                }
            }
        }

        require_once './views/products/create_variant.php';
    }

    // Hàm xử lý upload ảnh
    private function uploadImage($file)
    {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $file['name'];
        $filesize = $file['size'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Kiểm tra định dạng file
        if (!in_array($filetype, $allowed)) {
            return false;
        }

        // Kiểm tra kích thước (tối đa 5MB)
        if ($filesize > 5 * 1024 * 1024) {
            return false;
        }

        // Tạo tên file mới để tránh trùng
        $newname = time() . '_' . rand(1000, 9999) . '.' . $filetype;
        $upload_path = './uploads/' . $newname;

        // Kiểm tra thư mục uploads có tồn tại không
        if (!is_dir('./uploads/')) {
            mkdir('./uploads/', 0755, true);
        }

        // Move file từ temp đến thư mục uploads
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            return $newname;
        }

        return false;
    }

    // Hiển thị chi tiết sản phẩm
    public function detail()
    {
        $product_id = $_GET['id'] ?? null;
        if (!$product_id) {
            header('Location: ?act=/');
            exit();
        }

        $product = $this->productModel->find($product_id);
        if (!$product) {
            header('Location: ?act=/');
            exit();
        }

        $variants = $this->productModel->getVariants($product_id);
        require_once './views/products/detail.php';
    }
}
?>
