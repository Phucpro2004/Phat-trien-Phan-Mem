<?php
class AdminController {
    private $accountModel;

    public function __construct($db = null) { // Gán giá trị mặc định là null
        // Nạp AccountModel để tương tác với bảng tài khoản
        include_once 'app/models/AccountModel.php';

        // Nếu index.php không truyền $db, thì tự động khởi tạo kết nối mới giống các controller cũ
        if ($db === null) {
            // Hãy kiểm tra xem file kết nối DB thực tế của bạn nằm ở đâu để require cho đúng
            // Ví dụ nếu file kết nối của bạn tên là database.php hoặc Database.php:
            if (file_exists('app/config/database.php')) {
                require_once 'app/config/database.php';
            } elseif (file_exists('config/database.php')) {
                require_once 'config/database.php';
            }
            
            // Khởi tạo đối tượng database theo cấu trúc dự án của bạn
            if (class_exists('Database')) {
                $database = new Database();
                $db = $database->getConnection();
            }
        }

        $this->accountModel = new AccountModel($db);
    }

    // Trang hiển thị danh sách người dùng
    public function account() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // BẢO MẬT: Chỉ cho phép Admin truy cập, nếu là khách hàng (user) thì chặn ngay lập tức
        if (!isset($_SESSION['role']) || strtolower(trim($_SESSION['role'])) !== 'admin') {
            echo "<script>alert('Quyền truy cập bị từ chối! Khu vực dành riêng cho Admin.'); window.location.href='/product';</script>";
            exit();
        }

        $success = null;
        $error = null;

        // Xử lý các hành động POST (Đổi quyền hoặc Xóa người dùng)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $userId = $_POST['user_id'] ?? '';
        
            // 🔥 BỔ SUNG: Xử lý hành động Khóa / Mở khóa
            if ($action === 'toggle_status' && !empty($userId)) {
                $currentStatus = $_POST['current_status'] ?? 1;
                // Nếu đang hoạt động (1) -> Khóa (0), ngược lại nếu đang khóa (0) -> Mở khóa (1)
                $newStatus = ($currentStatus == 1) ? 0 : 1; 
        
                // Ngăn chặn Admin tự khóa chính mình
                $currentUser = $this->accountModel->getProfile($_SESSION['username_goc'] ?? '');
                if ($currentUser && $currentUser->id == $userId) {
                    $error = "Bạn không thể tự khóa tài khoản Admin của chính mình!";
                } else {
                    if ($this->accountModel->updateStatus($userId, $newStatus)) {
                        $success = ($newStatus == 0) ? "Đã khóa tài khoản thành công!" : "Đã mở khóa tài khoản thành công!";
                    } else {
                        $error = "Xử lý trạng thái tài khoản thất bại.";
                    }
                }
            }

            if ($action === 'delete' && !empty($userId)) {
                // Ngăn chặn Admin tự xóa chính mình (Dựa trên username gốc trong Session)
                $currentUser = $this->accountModel->getProfile($_SESSION['username_goc'] ?? '');
                if ($currentUser && $currentUser->id == $userId) {
                    $error = "Bạn không thể tự xóa tài khoản Admin của chính mình!";
                } else {
                    if ($this->accountModel->deleteUser($userId)) {
                        $success = "Đã xóa người dùng thành công!";
                    } else {
                        $error = "Xóa người dùng thất bại.";
                    }
                }
            }
        }

        // Lấy danh sách mới nhất để đổ ra view
        $account = $this->accountModel->getAllaccount();
        include 'app/views/admin/account.php';
    }
}