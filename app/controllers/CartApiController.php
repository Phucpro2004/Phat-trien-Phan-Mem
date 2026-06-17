<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');

class CartApiController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // =========================================================================
    // 1. GET /cart HOẶC GET /cart?action=total (Tương thích Postman Ảnh 1 & Ảnh 11)
    // =========================================================================
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');
        $cart = $_SESSION['cart'] ?? [];

        // Kiểm tra xem user có truyền tham số muốn tính tổng tiền không (?action=total)
        $action = isset($_GET['action']) ? trim($_GET['action']) : '';

        if ($action === 'total') {
            $totalItem = 0;
            $totalPrice = 0;
            foreach ($cart as $item) {
                $totalItem += $item['quantity'];
                $totalPrice += ($item['price'] * $item['quantity']);
            }

            http_response_code(200);
            echo json_encode([
                "success" => true,
                "total_items" => $totalItem,
                "total_price" => $totalPrice
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Mặc định: Trả về danh sách sản phẩm trong giỏ hàng
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "count" => count($cart),
            "data" => array_values($cart)
        ], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // 2. GET /cart/{id} -> Router tự gọi hàm này khi bạn truyền chuỗi phía sau
    // Xử lý luôn trường hợp nếu lỡ gõ /cart/total mà quên truyền tham số kiểu cũ
    // =========================================================================
    public function show($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $cart = $_SESSION['cart'] ?? [];

        // Nếu chuỗi truyền vào là 'total', tự động tính tổng tiền thay vì báo lỗi
        if ($id === 'total') {
            $totalItem = 0;
            $totalPrice = 0;
            foreach ($cart as $item) {
                $totalItem += $item['quantity'];
                $totalPrice += ($item['price'] * $item['quantity']);
            }
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "total_items" => $totalItem,
                "total_price" => $totalPrice
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Còn lại: Trả về chi tiết 1 sản phẩm cụ thể nằm trong giỏ nếu có
        if (isset($cart[$id])) {
            http_response_code(200);
            echo json_encode([
                "success" => true,
                "data" => $cart[$id]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Sản phẩm này không có trong giỏ hàng."
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    // =========================================================================
    // 3. POST /cart -> Thêm sản phẩm vào giỏ hàng
    // =========================================================================
    public function store()
    {
        header('Content-Type: application/json; charset=utf-8');
        $data = json_decode(file_get_contents("php://input"), true);
        
        $id = $data['product_id'] ?? null;
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;

        if ($quantity <= 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Số lượng sản phẩm phải lớn hơn 0."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Sản phẩm không tồn tại."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $p_name = isset($product->name) ? $product->name : ($product['name'] ?? '');
        $p_price = isset($product->price) ? $product->price : ($product['price'] ?? 0);
        $p_image = isset($product->image) ? $product->image : ($product['image'] ?? '');

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$id] = [
                "product_id" => (int)$id,
                "name" => $p_name,
                "price" => (float)$p_price,
                "image" => $p_image,
                "quantity" => $quantity
            ];
        }

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Đã thêm sản phẩm vào giỏ hàng thành công!",
            "cart" => array_values($_SESSION['cart'])
        ], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // 4. PUT /cart/{id} -> Cập nhật số lượng sản phẩm trong giỏ
    // =========================================================================
    public function update($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $data = json_decode(file_get_contents("php://input"), true);
        
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : null;

        if ($quantity === null || $quantity <= 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Số lượng phải lớn hơn 0."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!isset($_SESSION['cart'][$id])) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Sản phẩm này không tồn tại trong giỏ hàng."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $_SESSION['cart'][$id]['quantity'] = $quantity;

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Cập nhật số lượng thành công!",
            "cart" => array_values($_SESSION['cart'])
        ], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // 5. DELETE /cart/{id} -> Xóa một sản phẩm HOẶC xóa sạch giỏ hàng nếu id = clear
    // =========================================================================
    public function destroy($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        // Nếu client gọi DELETE /cart/clear -> Xóa sạch toàn bộ giỏ
        if ($id === 'clear') {
            $_SESSION['cart'] = [];
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Giỏ hàng đã được xóa sạch hoàn toàn!"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Còn lại: Xóa 1 sản phẩm theo mã ID cụ thể
        if (!isset($_SESSION['cart'][$id])) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Sản phẩm không có trong giỏ hàng."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        unset($_SESSION['cart'][$id]);

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Đã xóa sản phẩm khỏi giỏ hàng.",
            "cart" => array_values($_SESSION['cart'])
        ], JSON_UNESCAPED_UNICODE);
    }
}