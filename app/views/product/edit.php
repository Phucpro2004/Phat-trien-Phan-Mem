<?php include 'app/views/shares/header.php'; ?>

<style>
    /* 1. Định dạng tiêu đề chính */
    h1 {
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #fff !important;
        margin-top: 25px !important;
        margin-bottom: 20px !important;
    }

    /* 2. Biến form thành một hộp Box nhỏ gọn, bo góc đặt giữa màn hình */
    form {
        background: #fff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 25px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        max-width: 650px !important; /* Giới hạn độ rộng vừa phải */
        margin: 0 auto 15px auto !important;
        display: grid !important;
        grid-template-columns: repeat(12, 1fr) !important; /* Chia lưới nội bộ */
        gap: 15px !important;
    }

    /* 3. Sắp xếp lại các ô nhập liệu dạng hàng ngang (Grid column) */
    form .form-group {
        margin-bottom: 0 !important;
    }

    /* Ô Tên sản phẩm chiếm 7 phần */
    form .form-group:nth-of-type(1) {
        grid-column: span 7 !important;
    }

    /* Ô Giá sản phẩm chiếm 5 phần đưa lên cùng hàng với Tên */
    form .form-group:nth-of-type(3) {
        grid-column: span 5 !important;
    }

    /* Ô Danh mục và Mô tả chiếm toàn bộ chiều rộng */
    form .form-group:nth-of-type(4),
    form .form-group:nth-of-type(2) {
        grid-column: span 12 !important;
    }

    /* Khu vực file ảnh chiếm toàn bộ */
    form .form-group:nth-of-type(5) {
        grid-column: span 12 !important;
        background: #f8fafc !important;
        padding: 12px !important;
        border-radius: 6px !important;
        border: 1px dashed #cbd5e1 !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }

    /* 4. Định dạng chữ nhãn (Label) và ô Input */
    form .form-group label {
        font-weight: 600 !important;
        font-size: 13px !important;
        color: #4a5568 !important;
        margin-bottom: 5px !important;
        display: block !important;
    }

    form .form-control {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 6px 12px !important;
        font-size: 14px !important;
        color: #333 !important;
    }

    form textarea.form-control {
        rows: 3 !important; /* Giới hạn chiều cao ô mô tả */
        height: 80px !important;
    }

    /* 5. Ép hình ảnh cũ thu nhỏ siêu gọn (vừa đủ nhìn) */
    form .form-group img {
        width: 55px !important;
        height: 55px !important;
        object-fit: contain !important;
        background: #fff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 4px !important;
        margin-top: 5px !important;
        display: block !important;
    }

    /* 6. Định dạng nút Lưu thay đổi */
    form button[type="submit"] {
        grid-column: span 12 !important;
        background-color: #288ad6 !important;
        color: #fff !important;
        border: none !important;
        font-weight: 600 !important;
        padding: 8px 0 !important;
        border-radius: 6px !important;
        font-size: 14px !important;
        cursor: pointer !important;
        transition: background 0.2s !important;
        margin-top: 10px !important;
    }

    form button[type="submit"]:hover {
        background-color: #1e6fa8 !important;
    }

    /* 7. Định dạng nút Quay lại nằm dưới form */
    a.btn-secondary {
        display: block !important;
        max-width: 650px !important;
        margin: 0 auto !important;
        text-align: center !important;
        background-color: transparent !important;
        color: #a0aec0 !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        padding: 8px 0 !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        text-decoration: none !important;
        transition: all 0.2s !important;
    }

    a.btn-secondary:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #fff !important;
    }
</style>

<h1>Sửa sản phẩm</h1>
<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
<ul>
<?php foreach ($errors as $error): ?>
<li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="POST" action="/Product/update" enctype="multipart/form-data"
onsubmit="return validateForm();">
<input type="hidden" name="id" value="<?php echo $product->id; ?>">
<div class="form-group">
<label for="name">Tên sản phẩm:</label>
<input type="text" id="name" name="name" class="form-control" value="<?php
echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
</div>
<div class="form-group">
<label for="description">Mô tả:</label>
<textarea id="description" name="description" class="form-control"
required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8');
?></textarea>
</div>
<div class="form-group">
<label for="price">Giá:</label>
<input type="number" id="price" name="price" class="form-control" step="0.01"
value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>"
required>
</div>
<div class="form-group">
<label for="category_id">Danh mục:</label>
<select id="category_id" name="category_id" class="form-control" required>
<?php foreach ($categories as $category): ?>
<option value="<?php echo $category->id; ?>" <?php echo $category->id

== $product->category_id ? 'selected' : ''; ?>>

<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8');

?>

</option>
<?php endforeach; ?>
</select>
</div>
<div class="form-group">
<label for="image">Hình ảnh:</label>
<input type="file" id="image" name="image" class="form-control">
<input type="hidden" name="existing_image" value="<?php echo $product->image;
?>">
<?php if ($product->image): ?>

<img src="/<?php echo $product->image; ?>" alt="Product Image" style="max-
width: 100px;">

<?php endif; ?>
</div>
<button type="submit" class="btn btn-primary">Lưu thay đổi</button>
</form>
<a href="/Product/list" class="btn btn-secondary mt-2">Quay lại danh sách sản phẩm</a>
<?php include 'app/views/shares/footer.php'; ?>