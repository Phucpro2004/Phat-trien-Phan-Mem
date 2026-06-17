<?php include 'app/views/shares/header.php'; ?>

<style>
    /* KHU VỰC THAY ĐỔI GIAO DIỆN ĐĂNG KÝ THEO CHỦ ĐỀ IPHONE STORE */
    .register-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .register-card {
        background-color: var(--cyber-card, #161925);
        border: 2px solid var(--cyber-blue, #00f0ff);
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.2);
        padding: 40px;
        max-width: 550px;
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    /* Đường kẻ trang trí công nghệ phía trên hộp đăng ký */
    .register-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--tgdd-yellow, #fed100), var(--cyber-blue, #00f0ff));
    }

    .register-title {
        color: #fff;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-align: center;
        margin-bottom: 30px;
        text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        font-size: 1.8rem;
    }

    .register-title span {
        color: var(--tgdd-yellow, #fed100);
    }

    /* Định dạng nhãn text - Sửa triệt để lỗi chữ mờ khó nhìn */
    .form-label {
        color: #e0e6ed !important;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label i {
        color: var(--cyber-blue, #00f0ff);
    }

    /* Định dạng ô nhập liệu tương thích giao diện tối */
    .form-control, .form-select {
        background-color: rgba(15, 17, 26, 0.7) !important;
        border: 1px solid rgba(0, 240, 255, 0.3) !important;
        color: #fff !important;
        padding: 12px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        background-color: rgba(15, 17, 26, 0.9) !important;
        border-color: var(--cyber-blue, #00f0ff) !important;
        box-shadow: 0 0 10px rgba(0, 240, 255, 0.4) !important;
        outline: none;
    }

    /* Định dạng riêng cho ô chọn Role (Dropdown select) */
    .form-select option {
        background-color: #161925;
        color: #fff;
    }

    /* Nút đăng ký phong cách Cyber Vàng - Đen nổi bật */
    .btn-cyber-register {
        background: linear-gradient(45deg, #fed100, #ffb700);
        color: #000 !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        padding: 14px;
        border-radius: 8px;
        width: 100%;
        margin-top: 15px;
        box-shadow: 0 4px 15px rgba(254, 209, 0, 0.3);
        transition: all 0.3s ease;
    }

    .btn-cyber-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(254, 209, 0, 0.6);
        background: linear-gradient(45deg, #ffb700, #fed100);
    }

    /* Liên kết chuyển hướng dưới cùng */
    .redirect-link {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: #a0aec0;
    }

    .redirect-link a {
        color: var(--cyber-blue, #00f0ff);
        text-decoration: none;
        font-weight: 600;
    }

    .redirect-link a:hover {
        text-decoration: underline;
        color: var(--tgdd-yellow, #fed100);
    }
</style>

<div class="container">
    <div class="register-wrapper">
        <div class="register-card">
            <h2 class="register-title"><i class="fa-solid fa-bolt-lightning text-warning"></i> ĐĂNG KÝ <span>TÀI KHOẢN</span></h2>
            
            <form action="/Account/register" method="POST" onsubmit="return validatePassword()">
    <div class="mb-3">
        <label for="username" class="form-label">Tên đăng nhập</label>
        <input type="text" class="form-control" name="username" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
        <label for="fullname" class="form-label">Họ và tên</label>
        <input type="text" class="form-control" name="fullname" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mật khẩu</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Nhập lại mật khẩu</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
    </div>
    <button type="submit" class="btn btn-cyber-register">Tạo tài khoản</button>
</form>
        </div>
    </div>
</div>

<script>
function validatePassword() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirm_password").value;
    var errorDiv = document.getElementById("passwordError");

    if (password !== confirmPassword) {
        errorDiv.style.display = "block";
        return false;
    }
    errorDiv.style.display = "none";
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>