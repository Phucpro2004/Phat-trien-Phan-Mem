<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm - iPhone Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #0071e3; border: none; border-radius: 8px; }
        .btn-primary:hover { background-color: #0077ed; }
        .form-label { font-weight: 600; color: #333; }
        .header-title { font-weight: 700; color: #1d1d1f; }
        /* Style cho khung xem trước ảnh */
        #imagePreview { 
            max-width: 100%; 
            height: 200px; 
            border-radius: 10px; 
            display: none; 
            object-fit: contain;
            margin-top: 10px;
            border: 1px solid #dee2e6;
        }
    </style>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const imagePreview = document.getElementById('imagePreview');
            
            reader.onload = function() {
                if (reader.readyState === 2) {
                    imagePreview.src = reader.result;
                    imagePreview.style.display = 'block';
                }
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        function validateForm() {
            let name = document.getElementById('name').value;
            let price = document.getElementById('price').value;
            let image = document.getElementById('image').value;
            let errors = [];

            if (name.length < 10 || name.length > 100) {
                errors.push('Tên sản phẩm phải có từ 10 đến 100 ký tự.');
            }
            if (price <= 0 || isNaN(price)) {
                errors.push('Giá phải là một số dương lớn hơn 0.');
            }
            if (!image) {
                errors.push('Vui lòng chọn hình ảnh cho sản phẩm.');
            }

            if (errors.length > 0) {
                alert(errors.join('\n'));
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fab fa-apple me-2"></i> iPhone Store</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="mb-3">
                <a href="/Product/list" class="text-decoration-none text-muted">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>

            <div class="card p-4">
                <h2 class="header-title text-center mb-4">Thêm Sản Phẩm Mới</h2>

                <!-- QUAN TRỌNG: Thêm enctype để upload file -->
                <form method="POST" action="/Product/add" enctype="multipart/form-data" onsubmit="return validateForm();">
                    
                    <!-- Tên sản phẩm -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên sản phẩm</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-mobile-alt"></i></span>
                            <input type="text" class="form-control" id="name" name="name" placeholder="VD: iPhone 15 Pro Max" required>
                        </div>
                    </div>

                    <!-- Giá sản phẩm -->
                    <div class="mb-3">
                        <label for="price" class="form-label">Giá bán (VNĐ)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-tag"></i></span>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" placeholder="0.00" required>
                        </div>
                    </div>

                    <!-- CHỌN ẢNH SẢN PHẨM -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-image"></i></span>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(event)" required>
                        </div>
                        <div class="text-center">
                            <img id="imagePreview" src="#" alt="Xem trước hình ảnh">
                        </div>
                    </div>

                    <!-- Mô tả -->
                    <div class="mb-4">
                        <label for="description" class="form-label">Mô tả chi tiết</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Thông số kỹ thuật..." required></textarea>
                    </div>

                    <!-- Nút Submit -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>Xác nhận thêm sản phẩm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>