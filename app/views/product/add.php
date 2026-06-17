<?php include 'app/views/shares/header.php'; ?>

<style>
    /* ========================================================
       THIẾT KẾ KHUNG FORM THÊM SẢN PHẨM GỌN GÀNG, TINH TẾ
       ======================================================== */
    .form-card {
        background: #fff !important;
        border: 1px solid #f1f1f1 !important;
        border-radius: 8px !important;
        padding: 20px 25px !important; /* Khoảng đệm vừa phải giúp form gọn gàng */
        max-width: 600px !important;    /* Giới hạn độ rộng form vừa vặn, ôm sát màn hình */
        margin: 15px 0 30px 0 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;
    }

    /* Tiêu đề trang */
    h1 {
        font-size: 24px !important;
        margin-bottom: 5px !important;
    }

    /* Định dạng các nhãn chữ (Label) */
    .form-group label {
        font-weight: 600 !important;
        font-size: 13px !important;
        color: #444 !important;
        margin-bottom: 6px !important;
        display: block !important;
    }

    /* Thu nhỏ và làm mịn các ô nhập liệu (Input, Textarea, Select) */
    .form-control, 
    select.form-control {
        background-color: #fafafa !important;
        border: 1px solid #e0e0e0 !important;
        border-radius: 5px !important;
        padding: 8px 12px !important; /* Thu hẹp độ dày để ô nhập tinh tế hơn */
        font-size: 13px !important;
        color: #333 !important;
        transition: all 0.2s ease !important;
        margin-bottom: 15px !important; /* Khoảng cách đều nhau giữa các ô */
    }

    /* Hiệu ứng mượt mà khi click chọn vào ô nhập liệu */
    .form-control:focus {
        background-color: #fff !important;
        border-color: #288ad6 !important;
        box-shadow: 0 0 0 3px rgba(40, 138, 214, 0.15) !important;
        outline: none !important;
    }

    /* Định dạng riêng cho ô mô tả dài không bị quá bành trướng */
    textarea.form-control {
        height: 80px !important; 
        resize: vertical !important;
    }

    /* Tối ưu khu vực chọn tệp hình ảnh không bị lệch dòng */
    input[type="file"].form-control {
        padding: 5px !important; 
        background: #fff !important;
    }

    /* Khối chứa bộ đôi nút bấm hành động đưa lên một hàng */
    .form-actions {
        display: flex !important;
        gap: 10px !important;
        margin-top: 5px !important;
    }

    /* Nút "Thêm sản phẩm" xanh dương đậm đà, chuyên nghiệp */
    .btn-primary {
        background-color: #288ad6 !important;
        border-color: #288ad6 !important;
        padding: 8px 18px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        border-radius: 4px !important;
        transition: all 0.2s ease !important;
    }
    .btn-primary:hover {
        background-color: #1b74b9 !important;
        border-color: #1b74b9 !important;
    }

    /* Nút "Quay lại" thanh thoát, nhẹ nhàng */
    .btn-secondary {
        background-color: #f1f1f1 !important;
        border-color: #f1f1f1 !important;
        color: #555 !important;
        padding: 8px 18px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        border-radius: 4px !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        display: inline-block !important;
        text-align: center !important;
    }
    .btn-secondary:hover {
        background-color: #e4e4e4 !important;
        color: #333 !important;
    }

    /* Thu nhỏ khung thông báo lỗi cho cân xứng */
    .alert-danger {
        max-width: 600px !important;
        padding: 10px 15px !important;
        font-size: 13px !important;
        border-radius: 6px !important;
        margin-bottom: 15px !important;
    }
    .alert-danger ul {
        margin-bottom: 0 !important;
        padding-left: 20px !important;
    }
</style>

<h1>Thêm sản phẩm mới</h1>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul>
        <?php foreach ($errors as $error): ?>
        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="/Product/save" enctype="multipart/form-data" onsubmit="return validateForm();">
        
        <div class="form-group">
            <label for="name">Tên sản phẩm:</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả:</label>
            <textarea id="description" name="description" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label for="price">Giá:</label>
            <input type="number" id="price" name="price" class="form-control" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="category_id">Danh mục:</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category->id; ?>">
                    <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Hình ảnh:</label>
            <input type="file" id="image" name="image" class="form-control">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
            <a href="/Product/list" class="btn btn-secondary">Quay lại danh sách sản phẩm</a>
        </div>
        
    </form>
</div>

<?php include 'app/views/shares/footer.php'; ?>
