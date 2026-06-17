<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }
    // ==========================================
    // 1. XỬ LÝ ĐĂNG KÝ (CÓ XÁC THỰC EMAIL)
    // ==========================================
    public function register() {
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($fullname) || empty($password) || empty($email)) {
            $error = "Vui lòng nhập đầy đủ thông tin!";
        } elseif ($password !== $confirmPassword) {
            $error = "Mật khẩu nhập lại không khớp!";
        } else {
            // TUYỆT ĐỐI KHÔNG NHẬN $_POST['role']. Cố định 100% là 'user'
            $role = 'user'; 
            $token = bin2hex(random_bytes(32));
            
            $result = $this->accountModel->register($username, $password, $fullname, $email, $role, $token);

            if ($result) {
                $verifyLink = "http://" . $_SERVER['HTTP_HOST'] . "/account/verify?token=" . $token;
                echo "<div style='text-align:center; padding: 50px;'>
                        <h2>Đăng ký thành công!</h2>
                        <a href='$verifyLink'>Nhấn vào đây để xác thực tài khoản</a>
                      </div>";
                return;
            }
        }
    }
    if ($error) echo "<script>alert('$error');</script>";
    include 'app/views/account/register.php';
}
    // ==========================================
    // 2. HÀM XÁC THỰC EMAIL (MỚI)
    // ==========================================
    public function verify() {
        $token = $_GET['token'] ?? '';
        $account = $this->accountModel->getAccountByToken($token);

        if ($account) {
            $this->accountModel->markAsVerified($account->username);
            echo "<script>alert('Tài khoản đã được xác thực thành công! Bạn có thể đăng nhập.'); window.location.href='/account/login';</script>";
        } else {
            echo "<script>alert('Mã xác thực không hợp lệ!'); window.location.href='/account/login';</script>";
        }
    }

    // Đồng bộ hàm save() trỏ thẳng về hàm register() để dù Form của bạn Action vào đâu cũng chạy đúng
    public function save() {
        $this->register();
    }

    // ==========================================
    // 2. XỬ LÝ ĐĂNG NHẬP CHUẨN (Hàm login)
    // ==========================================
    public function login() {
        $this->checklogin();
    }

    // ==========================================
    // 3. ĐĂNG NHẬP (CÓ CHẶN CHƯA XÁC THỰC)
    // ==========================================
    public function checklogin() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $account = $this->accountModel->getAccountByUsername($username);

            if ($account) {
                if ($account->is_verified == 0) {
                    $error = "Tài khoản chưa xác thực email!";
                } elseif (password_verify($password, $account->password) || $password === $account->password) {
                    
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    // Lưu vào Session tiêu chuẩn
                    $_SESSION['username'] = $account->username;
                    $_SESSION['role'] = $account->role; 
                    
                    // GIẢI PHÁP CHO LARAGON: Tạo thêm 1 cookie tạm trong 1 tiếng để backup dữ liệu phiên
                    setcookie('logged_user', $account->username, time() + 3600, '/');
                    
                    header('Location: /product');
                    exit();
                } else {
                    $error = "Mật khẩu không chính xác!";
                }
            } else {
                $error = "Tài khoản không tồn tại!";
            }
            if ($error) echo "<script>alert('$error');</script>";
        }
        include 'app/views/account/login.php';
    }

    // ==========================================
    // 3. ĐĂNG XUẤT (Logout)
    // ==========================================
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['username'])) {
            $this->accountModel->updateRememberToken($_SESSION['username'], null);
        }
        $_SESSION = array();
        session_destroy();

        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, "/");
        }

        header('Location: /product');
        exit();
    }

    // ==========================================
    // 4. QUÊN MẬT KHẨU & ĐỔI MẬT KHẨU
    // ==========================================
    public function forgotPassword() {
        include 'app/views/account/forgot-password.php';
    }

    public function processForgot() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $account = $this->accountModel->getAccountByUsername($username);

            if ($account) {
                $roleDatabase = strtolower(trim($account->role));

                if ($roleDatabase === 'admin') {
                    echo "<script>alert('Hệ thống chặn: Tài khoản quản trị không được phép dùng tính năng này!');</script>";
                    include 'app/views/account/forgot-password.php';
                    return; 
                }

                $token = bin2hex(random_bytes(16));
                $this->accountModel->updateResetToken($username, $token);

                $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/account/resetPassword?token=" . $token;
                $success = "Xác thực thành công! Bấm vào liên kết để đổi mật khẩu:<br><a href='$resetLink'>$resetLink</a>";
                include 'app/views/account/forgot-password.php';
            } else {
                echo "<script>alert('Tên tài khoản không tồn tại!');</script>";
                include 'app/views/account/forgot-password.php';
            }
        }
    }

    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        $account = $this->accountModel->getAccountByToken($token);

        if ($account && !empty($token)) {
            include 'app/views/account/reset-password.php';
        } else {
            echo "<script>alert('Mã Token xác thực đã hết hạn hoặc không hợp lệ!'); window.location.href='/account/login';</script>";
        }
    }

    public function processReset() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';

            $account = $this->accountModel->getAccountByToken($token);

            if ($account) {
                $this->accountModel->resetPassword($account->username, $password);
                echo "<script>alert('Mật khẩu của bạn đã được cập nhật thành công.'); window.location.href='/account/login';</script>";
            } else {
                echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại!'); window.location.href='/account/login';</script>";
            }
        }
    }

    // ==========================================
    // 5. QUẢN LÝ HỒ SƠ cá nhân (Profile) - HOÀN CHỈNH & AN TOÀN
    // ==========================================
    public function profile() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Cơ chế khôi phục: Nếu Laragon làm rơi mất Session nhưng Cookie dự phòng vẫn còn
        if ((!isset($_SESSION['username']) || empty($_SESSION['username'])) && isset($_COOKIE['logged_user'])) {
            $_SESSION['username'] = $_COOKIE['logged_user'];
        }
        
        // Nếu cả hai đều trống thì mới ép buộc đăng nhập lại
        if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
            echo "<script>alert('Vui lòng đăng nhập để xem thông tin!'); window.location.href='/account/login';</script>";
            exit();
        }
    
        $username_db = $_SESSION['username']; 
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $fullName = trim($_POST['fullname'] ?? '');
    
            if (empty($fullName)) {
                echo "<script>alert('Họ và tên không được để trống!');</script>";
            } else {
                $result = $this->accountModel->updateProfile($username_db, $fullName);
                
                if ($result) {
                    $_SESSION['fullname'] = $fullName;
                    
                    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                        $fileTmpPath = $_FILES['avatar']['tmp_name'];
                        $fileName = $_FILES['avatar']['name'];
                        $fileSize = $_FILES['avatar']['size'];
                        
                        $fileNameCmps = explode(".", $fileName);
                        $ext = end($fileNameCmps);
                        $fileExtension = strtolower($ext);
    
                        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                        $maxFileSize = 2 * 1024 * 1024; 
    
                        if (!in_array($fileExtension, $allowedExtensions)) {
                            echo "<script>alert('Định dạng file không hợp lệ!');</script>";
                        } elseif ($fileSize > $maxFileSize) {
                            echo "<script>alert('Kích thước ảnh quá lớn (Phải dưới 2MB)!');</script>";
                        } else {
                            $newFileName = md5(time() . $username_db) . '.' . $fileExtension;
                            $uploadFileDir = 'public/uploads/avatars/';
                            
                            if (!is_dir($uploadFileDir)) {
                                mkdir($uploadFileDir, 0775, true);
                            }
    
                            $dest_path = $uploadFileDir . $newFileName;
    
                            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                                $this->accountModel->updateAvatar($username_db, $newFileName);
                                $_SESSION['avatar'] = $newFileName; 
                                echo "<script>alert('Cập nhật hồ sơ và ảnh đại diện thành công!');</script>";
                            } else {
                                echo "<script>alert('Không thể lưu tập tin vào hệ thống!');</script>";
                            }
                        }
                    } else {
                        echo "<script>alert('Cập nhật thông tin thành công!');</script>";
                    }
                }
            }
        }
    
        $account = $this->accountModel->getProfile($username_db);
    
        if ($account) {
            if (!isset($_SESSION['avatar']) && isset($account->avatar)) {
                $_SESSION['avatar'] = $account->avatar;
            }
            include 'app/views/account/profile.php';
        } else {
            echo "<script>alert('Không tìm thấy thông tin tài khoản trên hệ thống!'); window.location.href='/product';</script>";
        }
    }
}
?>