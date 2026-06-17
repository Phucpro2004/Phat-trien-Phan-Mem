<<<<<<< HEAD
<?php include 'app/views/shares/header.php'; ?>

<style>
    /* ========================================================
       CẤU HÌNH SLIDER CHẠY NGANG LIÊN TỤC DÙNG THẺ IMG (SỬA LỖI MẤT CHỮ)
       ======================================================== */
    .banner-container {
        width: 100% !important;
        margin: 15px 0 25px 0 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
        border-radius: 12px !important;
        overflow: hidden !important; /* Giấu các ảnh thừa ngoài khung */
        position: relative !important;
        background-color: #fff !important;
    }

    .banner-wrapper {
        display: flex !important;
        width: 300% !important; /* 3 banner xếp ngang */
        height: auto !important;
        /* Chuyển động mượt mà trong 15 giây, lặp vô tận */
        animation: slideBanners 15s infinite ease-in-out !important; 
    }

    /* Định dạng trực tiếp cho thẻ ảnh để tự co giãn tràn viền theo tỷ lệ gốc của chính nó */
    .banner-img-item {
        width: 33.333% !important; /* Chiếm đúng 1 phần trong tổng số 3 ảnh */
        height: auto !important;
        object-fit: cover !important; /* Phủ kín khung chứa mượt mà giống cover background */
        display: block !important;
        flex-shrink: 0 !important;
    }

    /* ĐỊNH NGHĨA CÁC BƯỚC DỊCH CHUYỂN BANNER LIÊN TỤC */
    @keyframes slideBanners {
        /* Banner 1 hiển thị */
        0%, 25% { transform: translateX(0); }
        
        /* Trượt sang Banner 2 */
        33%, 58% { transform: translateX(-33.333%); }
        
        /* Trượt sang Banner 3 */
        66%, 91% { transform: translateX(-66.666%); }
        
        /* Quay về Banner 1 ban đầu */
        100% { transform: translateX(0); }
    }

    /* Tạm dừng chuyển động khi người dùng rê chuột vào banner */
    .banner-container:hover .banner-wrapper {
        animation-play-state: paused !important;
    }


    /* ========================================================
       GIAO DIỆN SẢN PHẨM VÀ THÔNG BÁO LỖI (GIỮ NGUYÊN NỘI DUNG)
       ======================================================== */
    /* 2. Biến danh sách <ul> thành hệ thống lưới Grid */
    ul.list-group {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)) !important;
        gap: 20px !important;
        padding: 10px 0 !important;
        list-style: none !important;
    }

    /* 3. Thiết kế lại từng thẻ <li> thành khối hộp Card trắng bo góc */
    li.list-group-item {
        background: #fff !important;
        border: 1px solid #f1f1f1 !important;
        border-radius: 8px !important;
        padding: 15px 12px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-start !important;
        position: relative !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05) !important;
        transition: all 0.3s ease !important;
    }

    li.list-group-item:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
        border-color: #e0e0e0 !important;
        transform: translateY(-3px) !important;
        background: #fff !important;
    }

    /* 4. Định dạng lại thẻ chứa tên sản phẩm (<h2>) */
    li.list-group-item h2 {
        font-size: 15px !important;
        margin-top: 10px !important;
        margin-bottom: 8px !important;
        order: 2 !important;
    }

    li.list-group-item h2 a {
        color: #333 !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        text-decoration: none !important;
        display: -webkit-box !important;
        -webkit-line-clamp: 2 !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        height: 42px !important;
    }

    li.list-group-item h2 a:hover {
        color: #288ad6 !important;
    }

    /* 5. Định dạng lại khu vực ảnh sản phẩm */
    li.list-group-item img {
        order: 1 !important;
        max-width: 100% !important;
        height: 150px !important;
        object-fit: contain !important;
        margin: 0 auto 12px auto !important;
        display: block !important;
        transition: transform 0.3s ease !important;
    }

    li.list-group-item:hover img {
        transform: scale(1.05) !important;
    }

    /* 6. Định dạng phần mô tả (<p> đầu tiên) */
    li.list-group-item p:nth-of-type(1) {
        order: 3 !important;
        font-size: 13px !important;
        color: #666 !important;
        margin-bottom: 8px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

    /* 7. Định dạng phần Giá sản phẩm (<p> thứ 2) */
    li.list-group-item p:nth-of-type(2) {
        order: 4 !important;
        font-size: 16px !important;
        color: #d0021b !important;
        font-weight: bold !important;
        margin-bottom: 10px !important;
    }

    /* 8. Định dạng phần Danh mục (<p> thứ 3) thành nhãn "Vừa mở bán" */
    li.list-group-item p:nth-of-type(3) {
        order: 5 !important;
        background: linear-gradient(90deg, #ffecb3, #fff9c4) !important;
        color: #bd6900 !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 12px !important;
        width: fit-content !important;
        margin-bottom: 15px !important;
    }
    li.list-group-item p:nth-of-type(3) {
        font-size: 0 !important; 
    }
    li.list-group-item p:nth-of-type(3)::before {
        content: "🔥 Vừa mở bán" !important;
        font-size: 11px !important;
    }

    /* 9. Sắp xếp bộ đôi nút Sửa / Xóa lên góc trên bên phải Card */
    li.list-group-item a.btn-warning, 
    li.list-group-item a.btn-danger {
        position: absolute !important;
        top: 8px !important;
        z-index: 10 !important;
        padding: 2px 6px !important;
        font-size: 11px !important;
        font-weight: bold !important;
    }

    li.list-group-item a.btn-warning { right: 50px !important; }
    li.list-group-item a.btn-danger { right: 8px !important; }

    /* Định hình lại nút giỏ hàng thay thế vị trí cho chuỗi CSS "::after" cũ */
    .btn-add-cart {
        order: 6 !important;
        background-color: #f1f8fe !important;
        color: #288ad6 !important;
        border: 1px solid #288ad6 !important;
        width: 100% !important;
        padding: 8px 0 !important;
        border-radius: 4px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-align: center !important;
        text-decoration: none !important;
        display: block !important;
        transition: all 0.2s ease-in-out;
    }

    .btn-add-cart:hover {
        background-color: #288ad6 !important;
        color: #fff !important;
    }

    /* Khung thông báo lỗi tìm kiếm */
    .search-empty-alert {
        background-color: rgba(254, 240, 138, 0.05) !important;
        border: 1px dashed rgba(254, 240, 138, 0.3) !important;
        color: #fef08a !important;
        padding: 60px 20px !important;
        border-radius: 8px !important;
        text-align: center !important;
        grid-column: 1 / -1 !important;
        max-width: 1200px !important;    
        width: 100% !important;
        margin: 10px 0 !important;
    }
    /* KHỐI HỘP ĐẨY NÚT SANG BÊN PHẢI VÀ THẲNG HÀNG */
    .list-header {
        display: flex !important;
        justify-content: space-between !important; /* Đẩy h1 sang trái, nút bấm sang phải */
        align-items: center !important;        /* Căn cho chữ và nút thẳng hàng đều nhau */
        margin-bottom: 15px !important;        /* Tạo khoảng cách dưới hợp lý */
        width: 100% !important;
    }

    /* Đảm bảo h1 không bị dính margin thừa làm lệch hàng */
    h1 {
        font-size: 24px !important;
        margin: 0 !important; 
    }
</style>

<div class="list-header">
    <h1>Sản Phẩm Iphone</h1>
</div>

<div class="banner-container">
    <div class="banner-wrapper">
        <img class="banner-img-item" src="https://minhtuanmobile.com/uploads/slide/sal-khung-gio-vang-2-260523033724.png?format=original" alt="Banner 1">
        
        <img class="banner-img-item" src="https://minhtuanmobile.com/uploads/slide/san-deal-iphone-17-gia-tot-tai-minh-tuan-mobile-chi-tu-23x90k-1-260511090158.png?format=original" alt="Banner 2">
        
        <img class="banner-img-item" src="https://minhtuanmobile.com/uploads/slide/san-deal-macbook-air-gia-tot-thang-5-tai-minh-tuan-mobile-2-260521095202.png?format=original" alt="Banner 3">
    </div>
</div>

<?php if (!empty($product)): ?>
    <ul class="list-group">
        <?php foreach ($product as $product): ?>
        <li class="list-group-item">
            <?php if (SessionHelper::isAdmin()): ?>
                <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning">Sửa</a>
                <a href="/Product/delete/<?php echo $product->id; ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">Xóa</a>
            <?php endif; ?>

            <h2><a href="/Product/show/<?php echo $product->id; ?>"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></a></h2>

            <?php if ($product->image): ?>
            <img src="/<?php echo $product->image; ?>" alt="Product Image" style="max-width: 100px;">
            <?php endif; ?>

            <p><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Giá: <?php echo number_format($product->price, 0, ',', '.'); ?> VND</p>
            <p>Danh mục: <?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?></p>
            
            <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn-add-cart">Thêm vào giỏ hàng</a>
        </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <ul class="list-group">
        <div class="search-empty-alert">
            <span style="font-size: 20px; display: block; margin-bottom: 5px;">🔍</span>
            Không tìm thấy sản phẩm nào phù hợp với từ khóa "<strong><?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : ''; ?></strong>".
        </div>
    </ul>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
=======
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm - iPhone Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .thead-dark { background-color: #1d1d1f; color: white; }
        .product-name { font-weight: 600; color: #0071e3; text-decoration: none; }
        .price-text { font-weight: 700; color: #d70018; }
        .img-thumbnail-custom { width: 60px; height: 60px; object-fit: contain; border-radius: 8px; background: #fdfdfd; border: 1px solid #eee; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container"><a class="navbar-brand" href="#"><i class="fab fa-apple me-2"></i> iPhone Store</a></div>
</nav>

<div class="container">
    <div class="header-section d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Quản lý sản phẩm</h2>
            <p class="text-muted mb-0">Danh sách các thiết bị iPhone hiện có trong kho</p>
        </div>
        <a href="/Product/add" class="btn btn-primary btn-lg shadow-sm" style="border-radius: 10px; background-color: #0071e3;">
            <i class="fas fa-plus me-2"></i>Thêm sản phẩm mới
        </a>
    </div>

    <div class="table-container">
        <table class="table table-hover align-middle mb-0">
            <thead class="thead-dark">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Mô tả tóm tắt</th>
                    <th>Giá niêm yết</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">Không có sản phẩm nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td class="ps-4 fw-bold">#<?php echo $product->getID(); ?></td>
                        <td>
                            <?php 
                                $img = trim($product->getImage() ?? '');
                                $imagePath = (!empty($img)) 
                                    ? (strpos($img, 'http') === 0 ? $img : "/Project1/public/images/" . $img) 
                                    : "https://placehold.co/60x60?text=No+Image";
                            ?>
                            <img src="<?php echo $imagePath; ?>" class="img-thumbnail-custom" onerror="this.src='https://placehold.co/60x60?text=Error'">
                        </td>
                        <td><a href="#" class="product-name"><?php echo htmlspecialchars($product->getName()); ?></a></td>
                        <td><small class="text-muted"><?php echo mb_strimwidth(htmlspecialchars($product->getDescription()), 0, 60, "..."); ?></small></td>
                        <td><span class="price-text"><?php echo number_format($product->getPrice(), 0, ',', '.'); ?> đ</span></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="/Product/edit/<?php echo $product->getID(); ?>" class="btn btn-outline-primary btn-sm me-2"><i class="fas fa-edit"></i> Sửa</a>
                                <a href="/Product/delete/<?php echo $product->getID(); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa sản phẩm này?');"><i class="fas fa-trash-alt"></i> Xóa</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
>>>>>>> 9b6347029bd5d56951b86689eef554ae90ecb4d9
