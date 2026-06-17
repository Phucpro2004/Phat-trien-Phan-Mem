<?php
require_once('app/config/database.php');
require_once('app/helpers/JwtHandler.php');

class AccountApiController
{
    private $db;

    public function __construct()
    {
        $db = (new Database())->getConnection();
        $this->db = $db;
        $this->accountModel = new AccountModel($db); // Khởi tạo Model
    }

    // =========================================================================
    // 1. CỔNG INDEX MẶC ĐỊNH - Điều hướng tự động nếu Router ép gọi vào đây
    // =========================================================================
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');
        
        $action = isset($_GET['action']) ? trim($_GET['action']) : '';
        
        // Đón đầu điều hướng nếu Router trỏ nhầm phương thức HTTP sang index
        if ($action === 'register') {
            $this->register();
            exit;
        } elseif ($action === 'login') {
            $this->login();
            exit;
        } elseif ($action === 'forgot') {
            $this->forgot();
            exit;
        }

        // CHỨC NĂNG GỐC CỦA INDEX: Xem thông tin tài khoản đang đăng nhập (Cần JWT Token)
        $tokenData = JwtHandler::validateToken();
        $userId = $tokenData['user_id'];

        $stmt = $this->db->prepare("SELECT id, fullname, email, role FROM account WHERE id = :id");
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "user_info" => $user
        ], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // 2. CỔNG STORE - Xử lý phương thức POST chuẩn RESTful
    // =========================================================================
    public function store()
    {
        header('Content-Type: application/json; charset=utf-8');
        $action = isset($_GET['action']) ? trim($_GET['action']) : '';
        
        if ($action === 'register') {
            $this->register();
        } elseif ($action === 'login') {
            $this->login();
        } elseif ($action === 'forgot') {
            $this->forgot();
        } else {
            $this->index();
        }
    }

    // =========================================================================
    // 3. CỔNG UPDATE - Cập nhật hồ sơ / Đổi mật khẩu (PUT /account/{id})
    // =========================================================================
    public function update($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        // BẢO MẬT: Kiểm tra tính hợp lệ của mã JWT Token gửi lên từ Header
        $tokenData = JwtHandler::validateToken();
        $authUserId = $tokenData['user_id'];

        // Kiểm tra quyền hạn: Chỉ được chỉnh sửa chính mình (trừ phi tài khoản là admin)
        if ($authUserId != $id && $tokenData['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Forbidden. Bạn không có quyền chỉnh sửa tài khoản này."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $action = isset($_GET['action']) ? trim($_GET['action']) : '';
        $data = json_decode(file_get_contents("php://input"), true);

        // --- XỬ LÝ: CẬP NHẬT HỒ SƠ ---
        if ($action === 'profile') {
            $name = trim($data['name'] ?? '');
            if (empty($name)) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Tên hiển thị không được bỏ trống."], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $stmt = $this->db->prepare("UPDATE account SET name = :name WHERE id = :id");
            $stmt->execute([':name' => $name, ':id' => $id]);

            echo json_encode(["success" => true, "message" => "Cập nhật hồ sơ cá nhân thành công!"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // --- XỬ LÝ: ĐỔI MẬT KHẨU ---
        if ($action === 'password') {
            $oldPassword = $data['old_password'] ?? '';
            $newPassword = $data['new_password'] ?? '';

            if (empty($oldPassword) || empty($newPassword)) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Vui lòng nhập đầy đủ mật khẩu cũ và mật khẩu mới."], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $stmt = $this->db->prepare("SELECT password FROM account WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($oldPassword, $user['password'])) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Mật khẩu cũ không chính xác."], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $hashedNewPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE account SET password = :password WHERE id = :id");
            $stmt->execute([':password' => $hashedNewPassword, ':id' => $id]);

            echo json_encode(["success" => true, "message" => "Đổi mật khẩu tài khoản thành công!"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Hành động cập nhật không hợp lệ."], JSON_UNESCAPED_UNICODE);
    }

    // =========================================================================
    // KAI BÁO CÁC HÀM PHỤ TRỢ DẠNG PUBLIC ĐỂ ROUTER KHÔNG BỊ LỖI QUÉT QUYỀN
    // =========================================================================
    public function show($id) { $this->index(); }
    
    public function destroy($id) 
    { 
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(405);
        echo json_encode(["success" => false, "message" => "Phương thức không được hỗ trợ."], JSON_UNESCAPED_UNICODE);
    }

    // 4. LOGIC: ĐĂNG KÝ
    public function register()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $name = trim($data['name'] ?? '');

    if (empty($email) || empty($password) || empty($name)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Vui lòng nhập đầy đủ Name, Email và Password."], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $this->db->prepare("SELECT id FROM account WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Email này đã được đăng ký hệ thống."], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Hash mật khẩu 1 lần duy nhất
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $this->db->prepare("INSERT INTO account (username, fullname, email, password, role) 
                                VALUES (:username, :fullname, :email, :password, 'user')");
    
    // Gán kết quả thực thi vào biến $result
    $result = $stmt->execute([
        ':username' => $data['username'] ?? $email, 
        ':fullname' => $name, 
        ':email'    => $email,
        ':password' => $hashedPassword
    ]);

    if ($result) {
        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Đăng ký tài khoản thành công!"], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Lỗi hệ thống không lưu được dữ liệu."], JSON_UNESCAPED_UNICODE);
    }
    exit; // Luôn luôn exit sau khi trả về phản hồi API
}

    // 5. LOGIC: ĐĂNG NHẬP
    public function login()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $username = trim($data['username'] ?? ''); // Lấy username thay vì email
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Vui lòng nhập đầy đủ Username và Password."], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Sửa câu truy vấn tìm theo username
    $stmt = $this->db->prepare("SELECT * FROM account WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Kiểm tra mật khẩu
    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Tài khoản hoặc mật khẩu không chính xác."], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Tạo token (lưu ý: truyền cả role để sau này kiểm tra quyền Admin)
    // Trong AccountApiController.php - hàm login
$token = JwtHandler::generateToken([
    'user_id' => $user['id'],
    'role' => $user['role'] // Phải lưu role vào đây
]);
    
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Đăng nhập thành công!",
        "token" => $token,
        "role" => $user['role'] // Trả về role để client biết là Admin hay User
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

    // 6. LOGIC: QUÊN MẬT KHẨU MÔ PHỎNG
    public function forgot()
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $email = trim($data['email'] ?? '');
        if (empty($email)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Vui lòng nhập email cần khôi phục."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "[Mô phỏng] Hệ thống đã gửi liên kết đặt lại mật khẩu đến email: " . $email
        ], JSON_UNESCAPED_UNICODE);
    }
    public function checkAdminRole($tokenData) {
        if (!isset($tokenData['role']) || $tokenData['role'] !== 'admin') {
            http_response_code(403); // Forbidden
            echo json_encode(["success" => false, "message" => "Bạn không có quyền thực hiện hành động này!"]);
            exit;
        }
    }
}