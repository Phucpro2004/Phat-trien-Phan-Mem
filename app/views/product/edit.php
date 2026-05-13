<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm - iPhone Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .image-preview-container { text-align: center; padding: 15px; border: 1px dashed #ccc; border-radius: 10px; background-color: #fafafa; min-height: 180px; }
        #currentImagePreview { max-height: 160px; max-width: 100%; object-fit: contain; }
        .btn-update { background-color: #f56300; color: white; border-radius: 8px; padding: 12px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <a href="/Product/list" class="text-decoration-none text-muted fw-medium"><i class="fas fa-arrow-left"></i> Quay lại</a>
                <span class="badge bg-secondary">ID: #<?php echo $product->getID(); ?></span>
            </div>

            <div class="card p-4">
                <h2 class="text-center fw-bold mb-4">Chỉnh Sửa Sản Phẩm</h2>

                <form method="POST" action="/Product/edit/<?php echo $product->getID(); ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($product->getName()); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá niêm yết (VNĐ)</label>
                        <input type="number" class="form-control" name="price" value="<?php echo $product->getPrice(); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh hiện tại</label>
                        <div class="image-preview-container mb-2">
                            <?php 
                                $imgName = trim($product->getImage() ?? '');
                                $preview = (!empty($imgName)) 
                                    ? (strpos($imgName, 'http') === 0 ? $imgName : "/Project1/public/images/" . $imgName) 
                                    : "https://placehold.co/200x150?text=No+Image";
                            ?>
                            <img id="currentImagePreview" src="<?php echo $preview; ?>" onerror="this.src='https://placehold.co/200x150?text=Error'">
                        </div>
                        <input type="file" class="form-control" name="image" accept="image/*" onchange="document.getElementById('currentImagePreview').src = window.URL.createObjectURL(this.files[0])">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Mô tả sản phẩm</label>
                        <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($product->getDescription()); ?></textarea>
                    </div>

                    <div class="row g-2">
                        <div class="col-8 d-grid"><button type="submit" class="btn btn-update fw-bold">Lưu thay đổi</button></div>
                        <div class="col-4 d-grid"><a href="/Product/list" class="btn btn-outline-secondary">Hủy</a></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>