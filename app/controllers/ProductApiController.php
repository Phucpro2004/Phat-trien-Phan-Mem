<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductApiController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // =========================================================================
    // 1. API: Lấy danh sách sản phẩm + Tìm kiếm + Lọc + Sắp xếp (GET /api/Product)
    // =========================================================================
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        // Đọc các tham số query từ URL (nếu có)
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
        $sort = isset($_GET['sort']) ? strtolower(trim($_GET['sort'])) : null; // 'asc' hoặc 'desc'

        // 1. Gọi đúng hàm gốc trong ProductModel của bạn (getProduct)
        $products = $this->productModel->getProduct();
        
        // Nếu kết quả trả về dạng đối tượng PDOStatement hoặc không phải mảng, ép kiểu/fetch dữ liệu
        if (!is_array($products)) {
            $products = [];
        }

        // 2. TỰ ĐỘNG XỬ LÝ TÌM KIẾM THEO TÊN (Nếu có tham số ?search=...)
        if (!empty($search)) {
            $products = array_filter($products, function($item) use ($search) {
                // Hỗ trợ tìm kiếm không phân biệt chữ hoa / chữ thường
                $name = isset($item->name) ? $item->name : ($item['name'] ?? '');
                return mb_stripos($name, $search) !== false;
            });
        }

        // 3. TỰ ĐỘNG XỬ LÝ LỌC THEO DANH MỤC (Nếu có tham số ?category_id=...)
        if (!empty($category_id)) {
            $products = array_filter($products, function($item) use ($category_id) {
                $catId = isset($item->category_id) ? $item->category_id : ($item['category_id'] ?? null);
                return (int)$catId === (int)$category_id;
            });
        }

        // Đưa mảng về dạng index tuần tự sau khi sử dụng array_filter
        $products = array_values($products);

        // 4. TỰ ĐỘNG XỬ LÝ SẮP XẾP THEO GIÁ (Nếu có tham số ?sort=asc hoặc ?sort=desc)
        if ($sort === 'asc' || $sort === 'desc') {
            usort($products, function($a, $b) use ($sort) {
                $priceA = isset($a->price) ? $a->price : ($a['price'] ?? 0);
                $priceB = isset($b->price) ? $b->price : ($b['price'] ?? 0);
                
                if ($priceA == $priceB) return 0;
                
                if ($sort === 'asc') {
                    return ($priceA < $priceB) ? -1 : 1;
                } else {
                    return ($priceA > $priceB) ? -1 : 1;
                }
            });
        }
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "count" => count($products),
            "data" => $products
        ], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // 2. API: Lấy thông tin chi tiết sản phẩm theo ID (GET /api/Product/{id})
    // =========================================================================
    public function show($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $product = $this->productModel->getProductById($id);
        
        if ($product) {
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "data" => $product
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Không tìm thấy sản phẩm yêu cầu."
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    // =========================================================================
    // 3. API: Thêm sản phẩm mới (POST /api/Product)
    // =========================================================================
    public function store() {
        header('Content-Type: application/json; charset=utf-8');
        
        $json_data = file_get_contents("php://input");
        $json_data = trim($json_data);
        $data = json_decode($json_data, true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Dữ liệu gửi lên không đúng định dạng JSON hợp lệ!",
                "json_error" => json_last_error_msg()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Validate dữ liệu
        $errors = $this->validateData($data);
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "errors" => $errors
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // FIX LỖI FATAL ERROR: Gọi đúng tên hàm addProduct() với các tham số rời rạc
        $result = $this->productModel->addProduct(
            $data['name'],
            $data['description'] ?? '',
            $data['price'],
            $data['category_id'],
            $data['image'] ?? ''
        );

        if ($result) {
            http_response_code(201);
            echo json_encode([
                "success" => true,
                "message" => "Thêm sản phẩm mới thành công!"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Không thể thêm sản phẩm vào cơ sở dữ liệu."
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // =========================================================================
    // 4. API: Cập nhật sản phẩm theo ID (PUT /api/Product/{id})
    // =========================================================================
    public function update($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        
        // Kiểm tra sản phẩm có tồn tại thực tế không trước khi cập nhật
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Sản phẩm cần cập nhật không tồn tại."
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);
        
        // Bổ sung Validate chặt chẽ khi Sửa tương tự khi Thêm
        $errors = $this->validateData($data);
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "errors" => $errors
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $name = $data['name'];
        $description = $data['description'] ?? '';
        $price = $data['price'];
        $category_id = $data['category_id'];
        $image = $data['image'] ?? $product->image; // Giữ lại ảnh cũ nếu không truyền ảnh mới
        
        $result = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
        
        if ($result) {
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "message" => "Cập nhật thông tin sản phẩm thành công!"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Cập nhật thất bại hoặc dữ liệu không có thay đổi."
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    // =========================================================================
    // 5. API: Xóa sản phẩm theo ID (DELETE /api/Product/{id})
    // =========================================================================
    public function destroy($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Sản phẩm không tồn tại trên hệ thống."
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $result = $this->productModel->deleteProduct($id);
        
        if ($result) {
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "message" => "Xóa sản phẩm thành công!"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Lỗi hệ thống, không thể xóa sản phẩm."
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    // =========================================================================
    // 🛠️ HÀM PHỤ TRỢ: KIỂM TRA VALIDATE DỮ LIỆU ĐẦU VÀO THEO ĐỀ BÀI
    // =========================================================================
    private function validateData($data) {
        $errors = [];

        // 1. Tên sản phẩm không được rỗng
        if (!isset($data['name']) || empty(trim($data['name']))) {
            $errors['name'] = "Tên sản phẩm không được để trống";
        }

        // 2. Giá phải là số và lớn hơn 0
        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
            $errors['price'] = "Giá sản phẩm phải là số và lớn hơn 0";
        }

        // 3. Danh mục sản phẩm phải hợp lệ
        if (!isset($data['category_id']) || empty($data['category_id'])) {
            $errors['category_id'] = "Danh mục sản phẩm không hợp lệ";
        }

        // 4. Hình ảnh sản phẩm (nếu có) phải đúng định dạng mở rộng
        if (isset($data['image']) && !empty($data['image'])) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($data['image'], PATHINFO_EXTENSION));
            if (!empty($ext) && !in_array($ext, $allowedExtensions)) {
                $errors['image'] = "Định dạng hình ảnh không hợp lệ (Chỉ nhận jpg, jpeg, png, gif, webp)";
            }
        }

        return $errors;
    }
}
?>