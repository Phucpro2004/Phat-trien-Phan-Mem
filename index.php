<?php
// 1. KHỞI TẠO SESSION ĐỒNG BỘ
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/');
    session_start();
}

// 2. REQUIRE CÁC THÀNH PHẦN HỆ THỐNG
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/AccountModel.php';
require_once 'app/helpers/SessionHelper.php';

// 3. PHÂN TÍCH URL
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// 4. XỬ LÝ RIÊNG CHO ĐƯỜNG DẪN API (Ví dụ: localhost:8084/api/category)
if (isset($url[0]) && strtolower($url[0]) === 'api') {
    $apiResource = isset($url[1]) ? ucfirst($url[1]) : ''; // Ví dụ: Account hoặc Product
    $apiControllerName = $apiResource . 'ApiController';   // Thành: AccountApiController
    
    if (file_exists('app/controllers/' . $apiControllerName . '.php')) {
        require_once 'app/controllers/' . $apiControllerName . '.php';
        $controller = new $apiControllerName();
        
        $method = $_SERVER['REQUEST_METHOD'];
        $id = $url[2] ?? null;
        
        // Xác định action dựa trên HTTP Method
        switch ($method) {
            case 'GET':
                $action = $id ? 'show' : 'index';
                break;
            case 'POST':
                $action = 'store';
                break;
            case 'PUT':
                $action = 'update';
                break;
            case 'DELETE':
                $action = 'destroy';
                break;
            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method Not Allowed']);
                exit;
        }
        
        if (method_exists($controller, $action)) {
            if ($id) {
                call_user_func_array([$controller, $action], [$id]);
            } else {
                call_user_func_array([$controller, $action], []);
            }
            exit; // Thoát ngay lập tức sau khi gọi API thành công
        } else {
            http_response_code(444); // Đổi mã code lạ để dễ nhận biết lỗi
            echo json_encode(['message' => "Action '$action' không tồn tại trong controller $apiControllerName"]);
            exit;
        }
    } else {
        http_response_code(404);
        echo json_encode(['message' => "API Controller không tồn tại: $apiControllerName"]);
        exit;
    }
}

// =========================================================================
// 5. XỬ LÝ ĐỊNH TUYẾN WEB MVC THÔNG THƯỜNG (Chỉ chạy khi URL KHÔNG CÓ chữ 'api')
// =========================================================================

if (isset($url[0]) && $url[0] != '') {
    $controllerName = ucfirst($url[0]) . 'Controller';
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
} else {
    $controllerName = 'ProductController';
    $action = 'list'; 
}

if (file_exists('app/controllers/' . $controllerName . '.php')) {
    require_once 'app/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();
} else {
    die('Controller không tồn tại: ' . htmlspecialchars($controllerName));
}

if (method_exists($controller, $action)) {
    call_user_func_array([$controller, $action], array_slice($url, 2));
} else {
    die('Action không tồn tại: ' . htmlspecialchars($action));
}
?>
