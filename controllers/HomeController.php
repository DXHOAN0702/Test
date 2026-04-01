<?php 

class HomeController {
    private $productModel;

    public function __construct() {
        require_once './models/Product.php';
        $this->productModel = new Product();
    }

    public function home() {
        $top5ProductLatest = $this->productModel->getTop5Latest();
        require_once './views/home.php';
    }
}
?>