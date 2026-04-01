<?php

class Product
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Lấy danh sách tất cả sản phẩm với thông tin giá (từ variant đầu tiên)
    public function getAll()
    {
        $sql = "SELECT p.*, pv.price, pv.image_url, pv.stock_quantity,
                        c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN product_variants pv ON p.id = pv.product_id AND pv.id = (
                    SELECT MIN(id) FROM product_variants WHERE product_id = p.id
                )
                ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy 5 sản phẩm mới nhất
    public function getTop5Latest()
    {
        try {
            $sql = "SELECT p.*, c.name as category_name, pv.price, pv.image_url, pv.stock_quantity
                    FROM products p
                    LEFT JOIN categories c ON p.category_id = c.id
                    LEFT JOIN product_variants pv ON p.id = pv.product_id AND pv.id = (
                        SELECT MIN(id) FROM product_variants WHERE product_id = p.id
                    )
                    ORDER BY p.id DESC LIMIT 5";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }

    // Lấy sản phẩm theo ID
    public function find($id)
    {
        $sql = "SELECT p.*, c.name as category_name, pv.price, pv.image_url, pv.stock_quantity, pv.sku, pv.id as variant_id
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN product_variants pv ON p.id = pv.product_id AND pv.id = (
                    SELECT MIN(id) FROM product_variants WHERE product_id = p.id
                )
                WHERE p.id = :id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Thêm sản phẩm mới
    public function insert($name, $category_id, $brand, $summary, $description, $specifications)
    {
        try {
            $sql = "INSERT INTO products (name, category_id, brand, summary, description, specifications) 
                    VALUES (:name, :category_id, :brand, :summary, :description, :specifications)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':name' => $name,
                ':category_id' => $category_id,
                ':brand' => $brand,
                ':summary' => $summary,
                ':description' => $description,
                ':specifications' => $specifications
            ]);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    // Lấy ID của sản phẩm vừa thêm
    public function getLastInsertId()
    {
        return $this->conn->lastInsertId();
    }

    // Cập nhật sản phẩm
    public function update($id, $name, $category_id, $brand, $summary, $description, $specifications)
    {
        try {
            $sql = "UPDATE products 
                    SET name = :name, category_id = :category_id, brand = :brand, 
                        summary = :summary, description = :description, specifications = :specifications 
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':category_id' => $category_id,
                ':brand' => $brand,
                ':summary' => $summary,
                ':description' => $description,
                ':specifications' => $specifications
            ]);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        try {
            // Xóa variants trước
            $sql = "DELETE FROM product_variants WHERE product_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            // Xóa product
            $sql = "DELETE FROM products WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    // ========== PRODUCT VARIANTS ==========
    
    // Thêm variant cho sản phẩm
    public function insertVariant($product_id, $sku, $price, $stock_quantity, $image_filename = null)
    {
        try {
            $sql = "INSERT INTO product_variants (product_id, sku, price, stock_quantity, image_url) 
                    VALUES (:product_id, :sku, :price, :stock_quantity, :image_url)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':product_id' => $product_id,
                ':sku' => $sku,
                ':price' => $price,
                ':stock_quantity' => $stock_quantity,
                ':image_url' => $image_filename
            ]);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    // Lấy danh sách variants của sản phẩm
    public function getVariants($product_id)
    {
        $sql = "SELECT * FROM product_variants WHERE product_id = :product_id ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':product_id' => $product_id]);
        return $stmt->fetchAll();
    }

    // Cập nhật variant
    public function updateVariant($variant_id, $sku, $price, $stock_quantity, $image_filename = null)
    {
        try {
            if ($image_filename) {
                $sql = "UPDATE product_variants 
                        SET sku = :sku, price = :price, stock_quantity = :stock_quantity, image_url = :image_url
                        WHERE id = :id";
                $params = [
                    ':id' => $variant_id,
                    ':sku' => $sku,
                    ':price' => $price,
                    ':stock_quantity' => $stock_quantity,
                    ':image_url' => $image_filename
                ];
            } else {
                $sql = "UPDATE product_variants 
                        SET sku = :sku, price = :price, stock_quantity = :stock_quantity
                        WHERE id = :id";
                $params = [
                    ':id' => $variant_id,
                    ':sku' => $sku,
                    ':price' => $price,
                    ':stock_quantity' => $stock_quantity
                ];
            }
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    // Xóa variant
    public function deleteVariant($variant_id)
    {
        $sql = "DELETE FROM product_variants WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $variant_id]);
    }

    // Lấy thông tin variant
    public function findVariant($variant_id)
    {
        $sql = "SELECT * FROM product_variants WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $variant_id]);
        return $stmt->fetch();
    }

    // Lấy danh sách thương hiệu (duy nhất)
    public function getBrands()
    {
        $sql = "SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy danh sách danh mục
    public function getCategories()
    {
        $sql = "SELECT id, name FROM categories ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>