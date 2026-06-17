<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
// TÍCH HỢP TỪ CODE MẪU: Nhúng SessionHelper để kiểm tra quyền
require_once 'app/helpers/SessionHelper.php';

class ProductController {
    private $productModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // TÍCH HỢP TỪ CODE MẪU: Hàm hỗ trợ kiểm tra quyền Admin nhanh
    private function isAdmin() {
        return SessionHelper::isAdmin();
    }

    public function index() {
        // 1. Kiểm tra xem có tham số 'category_id' trên đường dẫn không
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : null;

        // 2. Nếu có category_id thì gọi hàm lọc, nếu không thì lấy tất cả
        if ($categoryId) {
            $product = $this->productModel->getProductByCategory($categoryId);
        } else {
            $product = $this->productModel->getProduct();
        }

        // 3. Truyền dữ liệu vào view
        include 'app/views/product/list.php';
    }

    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function add() {
        // TÍCH HỢP TỪ CODE MẪU: Chặn nếu không phải Admin
        if (!SessionHelper::isAdmin()) {
        echo "<script>alert('Tài khoản không tồn tại hoặc không có quyền Admin!'); window.location.href='/Account/login';</script>";
        exit();
    }

        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save() {
        // TÍCH HỢP TỪ CODE MẪU: Chặn nếu không phải Admin
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = "";
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /Product');
            }
        }
    }

    public function edit($id) {
        // TÍCH HỢP TỪ CODE MẪU: Chặn nếu không phải Admin
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }

        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update() {
        // TÍCH HỢP TỪ CODE MẪU: Chặn nếu không phải Admin
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'];
            }
            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            if ($edit) {
                header('Location: /Product');
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    public function delete($id) {
        // TÍCH HỢP TỪ CODE MẪU: Chặn nếu không phải Admin
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }

        if ($this->productModel->deleteProduct($id)) {
            header('Location: /Product');
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    private function uploadImage($file) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn.");
        }
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.");
        }
        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }
        return $target_file;
    }

    public function list() {
        $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
        $productModel = new ProductModel($this->db);

        if (!empty($searchTerm)) {
            // Gọi hàm tìm kiếm từ Model
            $product = $productModel->searchProduct($searchTerm);
        } else {
            // Nếu không tìm kiếm thì lấy hết như cũ
            $product = $productModel->getProduct(); 
        }

        // Truyền dữ liệu sang view list.php
        include 'app/views/product/list.php';
    }

    // =========================================================================
    // GIỮ NGUYÊN CÁC PHƯƠNG THỨC GIỎ HÀNG, ĐẶT HÀNG VÀ THANH TOÁN CỦA BẠN
    // =========================================================================

    public function addToCart($id) {
        // 1. CHẶN BẢO MẬT: Chưa đăng nhập thì không được mua sản phẩm
        if (!SessionHelper::isLoggedIn()) {
            echo "<script>alert('Vui lòng đăng nhập tài khoản Khách hàng để thực hiện chức năng mua hàng!'); window.location.href='/Account/login';</script>";
            exit;
        }

        // 2. CHẶN BẢO MẬT: Nếu là Admin thì không được mua sản phẩm
        if (SessionHelper::getRole() === 'admin') {
            echo "<script>alert('Tài khoản Admin chỉ dùng để quản trị, không có chức năng mua hàng!'); window.location.href='/Product';</script>";
            exit;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            echo "<script>alert('Không tìm thấy sản phẩm!'); window.history.back();</script>";
            return;
        }
    
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }
    
        // THAY VÌ HEADER, DÙNG JAVASCRIPT ĐỂ BÁO THÀNH CÔNG VÀ QUAY LẠI TRANG TRƯỚC
        echo "<script>
                alert('Đã thêm sản phẩm vào giỏ hàng thành công!');
                window.location.href = document.referrer; 
              </script>";
        exit;
    }

    public function cart() {
        // CHẶN BẢO MẬT: Nếu không phải tài khoản khách hàng thông thường thì không cho xem giỏ
        if (!SessionHelper::isLoggedIn() || SessionHelper::getRole() !== 'user') {
            header('Location: /Product');
            exit;
        }

        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/product/Cart.php';
    }

    public function checkout() {
        // CHẶN BẢO MẬT: Chỉ cho người dùng đặt hàng công khai
        if (!SessionHelper::isLoggedIn() || SessionHelper::getRole() !== 'user') {
            header('Location: /Product');
            exit;
        }

        include 'app/views/product/checkout.php';
    }

    public function processCheckout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // CHẶN BẢO MẬT: Xác thực quyền một lần nữa trước khi ghi dữ liệu vào DB
        if (!SessionHelper::isLoggedIn() || SessionHelper::getRole() !== 'user') {
            echo "Bạn không có quyền thực hiện thanh toán đơn hàng này!";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            // Kiểm tra giỏ hàng
            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                header('Location: /Product/cart');
                exit;
            }

            // Sao chép toàn bộ giỏ hàng sang Session tạm 'last_order' để mang sang trang thành công hiển thị
            $_SESSION['last_order'] = $_SESSION['cart'];

            // Bắt đầu giao dịch (Transaction) Lưu database đơn hàng của bạn
            $this->db->beginTransaction();
            try {
                // Lưu thông tin đơn hàng vào bảng orders
                $query = "INSERT INTO orders (name, phone, address) VALUES (:name, :phone, :address)";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
                $stmt->execute();
                
                $order_id = $this->db->lastInsertId();

                // Lưu chi tiết đơn hàng vào bảng order_details
                $cart = $_SESSION['cart'];
                foreach ($cart as $product_id => $item) {
                    $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                              VALUES (:order_id, :product_id, :quantity, :price)";
                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);
                    $stmt->execute();
                }

                // Xóa hẳn giỏ hàng hiện tại sau khi đặt hàng thành công
                unset($_SESSION['cart']);

                // Commit giao dịch database
                $this->db->commit();

                // Chuyển hướng đến trang xác nhận đơn hàng
                header('Location: /Product/orderConfirmation');
                exit;
            } catch (Exception $e) {
                // Rollback giao dịch nếu có lỗi xảy ra
                $this->db->rollBack();
                // Nếu lỗi database thì xóa session tạm đi
                unset($_SESSION['last_order']);
                echo "Đã xảy ra lỗi khi xử lý đơn hàng: " . $e->getMessage();
            }
        } else {
            header('Location: /Product');
            exit;
        }
    }

    // Hàm hiển thị trang thông báo đặt hàng thành công
    public function orderConfirmation() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Lấy dữ liệu giỏ hàng vừa mua từ session tạm thời ra
        $orderedItems = isset($_SESSION['last_order']) ? $_SESSION['last_order'] : [];

        // 1. Gọi view hiển thị ra giao diện trước để view kịp xử lý dữ liệu từ biến và session
        include 'app/views/product/orderConfirmation.php';

        // 2. MỚI: Đổi vị trí unset xuống ĐÂY. Sau khi view chạy xong, session mới bị xóa 
        // để tránh việc F5 (tải lại trang) bị lặp lại dữ liệu đơn hàng.
        unset($_SESSION['last_order']);
    }

    // Hàm tăng / giảm số lượng sản phẩm
    public function updateCartQuantity($id, $action) {
        if (isset($_SESSION['cart'][$id])) {
            if ($action === 'increase') {
                $_SESSION['cart'][$id]['quantity']++;
            } elseif ($action === 'decrease') {
                $_SESSION['cart'][$id]['quantity']--;
                // Nếu giảm xuống 0 thì tự động xóa sản phẩm khỏi giỏ
                if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header('Location: /Product/cart');
    }

    // Hàm xóa hẳn sản phẩm khỏi giỏ hàng nếu khách không mua nữa
    public function removeFromCart($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /Product/cart');
    }

    // Hàm hiển thị danh sách sản phẩm kèm nút Sửa/Xóa cho Admin
    public function adminList() {
        // CHẶN BẢO MẬT: Nếu không phải Admin thì không cho vào trang này
        if (!$this->isAdmin()) {
            echo "<script>alert('Quyền truy cập bị từ chối! Chỉ Admin mới có thể quản lý sản phẩm.'); window.location.href='/Product';</script>";
            exit;
        }

        // Khởi tạo model với biến db của controller
        $productModel = new ProductModel($this->db); 
        
        // ĐỔI THÀNH getProduct() ĐỂ KHỚP VỚI FILE MODEL CỦA BẠN
        $product = $productModel->getProduct(); 
        
        require_once 'app/views/product/admin_list.php';
    }
}
?>