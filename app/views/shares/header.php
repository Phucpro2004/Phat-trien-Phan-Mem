<?php
// TÍCH HỢP TỪ CODE MẪU: Nhúng SessionHelper để kiểm tra quyền hiển thị
require_once 'app/helpers/SessionHelper.php';

// Khởi tạo session an toàn để kiểm tra trạng thái đăng nhập
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPHONE STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --cyber-dark: #0f111a;
            --cyber-card: #161925;
            --tgdd-yellow: #fed100;
            --cyber-blue: #00f0ff;
            --cyber-neon: #ff007f;
        }

        body {
            background-color: var(--cyber-dark);
            color: #e0e6ed;
            font-family: 'Segoe UI', Roboto, sans-serif;
            background-image: 
                linear-gradient(rgba(0, 240, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 240, 255, 0.03) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* --- CẤU TRÚC HEADER GIỐNG TGDD NỀN VÀNG --- */
        .tgdd-header {
            background-color: var(--tgdd-yellow);
            padding: 10px 0;
            color: #000;
            box-shadow: 0 4px 15px rgba(254, 209, 0, 0.2);
            border-bottom: 2px solid var(--cyber-blue);
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand-logo {
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            color: #000;
            text-decoration: none;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        /* Thanh tìm kiếm bo tròn bo góc giống hình mẫu */
        .search-box {
            flex: 1;
            max-width: 500px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 8px 15px 8px 40px;
            border-radius: 20px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 14px;
            background-color: #fff;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .header-meta-links {
            display: flex;
            gap: 20px;
            font-size: 14px;
            font-weight: 500;
            align-items: center;
        }

        .header-meta-links a {
            color: #000;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        /* Thanh menu chứa các danh mục thiết bị */
        .tgdd-navigation {
            display: flex;
            justify-content: space-between;
            overflow-x: auto;
            padding: 10px 0 5px 0;
            margin-top: 5px;
            gap: 15px;
        }

        .nav-item-link {
            color: #000;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .nav-item-link:hover {
            background-color: rgba(0, 0, 0, 0.08);
        }

        /* --- PHONG CÁCH TƯƠNG LAI CHO CÁC KHU VỰC KHÁC --- */
        .futuristic-title {
            font-size: 2rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #fff;
            text-shadow: 0 0 10px var(--cyber-blue), 0 0 20px rgba(0, 240, 255, 0.5);
            border-left: 4px solid var(--cyber-blue);
            padding-left: 15px;
            margin-bottom: 25px;
        }

        .cyber-btn-add {
            background: linear-gradient(45deg, #00f0ff, #0072ff);
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cyber-btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.8);
            color: #fff;
        }
    </style>
</head>
<body>

<header class="tgdd-header">
    <div class="container">
        <div class="header-top">
            <a href="/Product" class="brand-logo">
                <i class="fa-solid fa-bolt-lightning text-dark"></i> IPHONE STORE
            </a>
            
            <form action="/Product/list" method="GET" class="search-box">
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm kiếm sản phẩm, danh mục..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <i class="fa-solid fa-magnifying-glass"></i>
            </form>
            
            <div class="header-meta-links">
                <a href="/product"><i class="fa-solid fa-house"></i> Trang chủ</a>
                
                <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
                    <a href="/product/list">
                        <i class="fas fa-boxes"></i> Danh sách sản phẩm
                    </a>
                    <a href="/Product/add">
                        <i class="fa-solid fa-plus-circle"></i> Thêm sản phẩm
                    </a>
                <?php endif; ?>

                <a href="/Product/cart"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</a>
                
                <?php if (SessionHelper::isLoggedIn()): ?>
                    <a href="/account/profile" class="d-flex align-items-center gap-2">
                        <?php 
                            $headerAvatar = (!empty($_SESSION['avatar']) && file_exists('public/uploads/avatars/' . $_SESSION['avatar'])) 
                                            ? '/public/uploads/avatars/' . $_SESSION['avatar'] 
                                            : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                        ?>
                        <img src="<?php echo $headerAvatar; ?>" alt="Avatar" 
                             style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 1.5px solid #000;">
                            
                        <span>
                            <?php echo !empty($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                            (<?php echo htmlspecialchars($_SESSION['role'] ?? 'user'); ?>)
                        </span>
                    </a>
                    <a href="/Account/logout" class="text-danger fw-bold"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                <?php else: ?>
                    <a href="/Account/login"><i class="fa-solid fa-user"></i> Đăng nhập</a>
                    <a href="/Account/register"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="tgdd-navigation">
            <a href="/Product/index?category_id=1" class="nav-item-link">
                <i class="fa-solid fa-mobile-screen-button"></i> Điện thoại
            </a>
            <a href="/Product/index?category_id=2" class="nav-item-link">
                <i class="fa-solid fa-laptop"></i> Laptop
            </a>
            <a href="/Product/index?category_id=3" class="nav-item-link">
                <i class="fa-solid fa-headphones"></i> Tablet
            </a>
            <a href="/Product/index?category_id=4" class="nav-item-link">
                <i class="fa-solid fa-business-time"></i> Phụ kiện
            </a>
            <a href="/Product/index?category_id=5" class="nav-item-link">
                <i class="fa-solid fa-tablet-screen-button"></i> Âm thanh
            </a>
        </div>
    </div>
</header>

<div class="container mt-5">