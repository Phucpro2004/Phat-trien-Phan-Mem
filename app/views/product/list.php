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