<?php include 'app/views/shares/header.php'; ?>

<style>
    /* KHU VỰC THAY ĐỔI GIAO DIỆN ĐĂNG NHẬP THEO CHỦ ĐỀ IPHONE STORE */
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .login-card {
        background-color: var(--cyber-card, #161925);
        border: 2px solid var(--cyber-blue, #00f0ff);
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.2);
        padding: 40px;
        max-width: 480px;
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    /* Đường kẻ trang trí công nghệ phía trên hộp đăng nhập */
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--tgdd-yellow, #fed100), var(--cyber-blue, #00f0ff));
    }

    .login-title {
        color: #fff;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-align: center;
        margin-bottom: 10px;
        text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        font-size: 1.8rem;
    }

    .login-title span {
        color: var(--tgdd-yellow, #fed100);
    }

    .login-subtitle {
        color: #a0aec0;
        text-align: center;
        font-size: 14px;
        margin-bottom: 30px;
    }

    /* Định dạng nhãn text - Đưa lên trên ô nhập liệu và đổi màu hiển thị cực rõ */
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

    /* Nút Đăng nhập phong cách Cyber Vàng - Đen nổi bật */
    .btn-cyber-login {
        background: linear-gradient(45deg, #fed100, #ffb700);
        color: #000 !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        padding: 14px;
        border-radius: 8px;
        width: 100%;
        margin-top: 10px;
        box-shadow: 0 4px 15px rgba(254, 209, 0, 0.3);
        transition: all 0.3s ease;
    }

    .btn-cyber-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(254, 209, 0, 0.6);
        background: linear-gradient(45deg, #ffb700, #fed100);
    }

    /* Các liên kết bổ sung & Mạng xã hội */
    .forgot-link {
        text-align: right;
        margin-top: -5px;
        margin-bottom: 20px;
    }

    .forgot-link a {
        color: #a0aec0;
        font-size: 13px;
        text-decoration: none;
    }

    .forgot-link a:hover {
        color: var(--cyber-blue, #00f0ff);
        text-decoration: underline;
    }

    .social-login-title {
        display: flex;
        align-items: center;
        text-align: center;
        color: #718096;
        font-size: 12px;
        margin: 25px 0 15px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .social-login-title::before, .social-login-title::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .social-login-title:not(:empty)::before { margin-right: .5em; }
    .social-login-title:not(:empty)::after { margin-left: .5em; }

    .social-icons a {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.05);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        background-color: rgba(0, 240, 255, 0.1);
        border-color: var(--cyber-blue, #00f0ff);
        color: var(--cyber-blue, #00f0ff);
        transform: translateY(-2px);
    }

    .redirect-link {
        text-align: center;
        margin-top: 25px;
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
    <div class="login-wrapper">
        <div class="login-card">
            <h2 class="login-title"><i class="fa-solid fa-bolt-lightning text-warning"></i> ĐĂNG NHẬP <span>HỆ THỐNG</span></h2>
            <p class="login-subtitle">Vui lòng nhập tài khoản và mật khẩu của bạn!</p>
            
            <form action="/account/checklogin" method="post">
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center fw-bold mb-3" style="border-radius: 8px; font-size: 14px;">
                        ❌ <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label" for="username"><i class="fas fa-user"></i> Tài khoản (Username)</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Nhập tài khoản của bạn..." 
                        value="<?php echo isset($_COOKIE['saved_username']) ? htmlspecialchars($_COOKIE['saved_username'], ENT_QUOTES, 'UTF-8') : ''; ?>" required />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password"><i class="fas fa-lock"></i> Mật khẩu (Password)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required />
                </div>


                <!-- 2. Ô CHECKBOX GHI NHỚ: Tự động tích chọn sẵn nếu hệ thống đang lưu tài khoản cũ -->
                <div class="mb-3 form-check d-flex align-items-center justify-content-between">
                    <div>
                        <input type="checkbox" class="form-check-input bg-dark border-secondary" id="remember" name="remember"
                            <?php echo isset($_COOKIE['saved_username']) ? 'checked' : ''; ?>>
                        <label class="form-check-label text-light ms-1" for="remember" style="font-size: 14px; cursor: pointer;">
                            Ghi nhớ đăng nhập
                        </label>
                    </div>
                    <a href="/account/forgotPassword" class="text-info text-decoration-none" style="font-size: 14px;">Quên mật khẩu?</a>
                </div>

                <button class="btn btn-cyber-login" type="submit">
                    <i class="fas fa-sign-in-alt me-2"></i> Đăng nhập ngay
                </button>

                <div class="social-login-title">Hoặc đăng nhập với</div>
                <div class="d-flex justify-content-center gap-3 social-icons">
                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                    <a href="#!"><i class="fab fa-twitter"></i></a>
                    <a href="#!"><i class="fab fa-google"></i></a>
                </div>
                
                <div class="redirect-link">
                    Bạn chưa có tài khoản? <a href="/account/register">Đăng ký ngay</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>