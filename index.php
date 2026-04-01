<?php 
session_start();
// 1. Require các file chung
require_once './commons/env.php';
require_once './commons/function.php';

// 2. Require Controllers và Models (bao gồm cả của Category mới)
require_once './controllers/HomeController.php';
require_once './controllers/CategoryController.php'; 
require_once './controllers/AuthController.php';
require_once './controllers/OrderController.php';
require_once './controllers/ProductController.php';

require_once './models/Order.php';
require_once './models/Product.php';
require_once './models/Category.php';
require_once './models/User.php';
$act = $_GET['act'] ?? '/';

switch ($act) {
    // --- TRANG CLIENT ---
    case '/':
        (new HomeController())->home();
        break;

    // --- TRANG ADMIN (Gộp chung tại đây) ---
    case 'admin-categories': // Danh sách danh mục
        (new CategoryController())->index();
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'admin-category-create': // Thêm danh mục
        (new CategoryController())->create();
        break;

    case 'admin-category-delete': // Xóa danh mục
        (new CategoryController())->destroy();
        break;
    case 'admin-category-edit':
        (new CategoryController())->edit();
        break;
    
    // --- QUẢN LÝ SẢN PHẨM ---
    case 'admin-products': // Danh sách sản phẩm
        (new ProductController())->index();
        break;
    case 'admin-product-create': // Thêm sản phẩm
        (new ProductController())->create();
        break;
    case 'admin-product-edit': // Sửa sản phẩm
        (new ProductController())->edit();
        break;
    case 'admin-product-delete': // Xóa sản phẩm
        (new ProductController())->destroy();
        break;
    case 'admin-variant-edit': // Sửa biến thể sản phẩm
        (new ProductController())->editVariant();
        break;
    case 'admin-variant-create': // Thêm biến thể sản phẩm
        (new ProductController())->createVariant();
        break;
    case 'admin-variant-delete': // Xóa biến thể sản phẩm
        (new ProductController())->deleteVariant();
        break;
    case 'admin-variant-update-inline': // Cập nhật biến thể inline
        (new ProductController())->updateVariantInline();
        break;
    case 'product-detail': // Chi tiết sản phẩm
        (new ProductController())->detail();
        break;
    
    case 'admin-users':
        (new AuthController())->adminIndex();
        break;
    case 'admin-user-edit':
        (new AuthController())->adminEdit();
        break;
    case 'admin-user-delete':
        (new AuthController())->adminDelete();
        break;
    case 'admin-orders':
        (new OrderController())->index();
        break;
    case 'admin-order-detail':
        (new OrderController())->detail();
        break;
    default:
        echo "404 - Trang không tồn tại";
        break;

}