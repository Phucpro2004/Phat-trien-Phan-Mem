<?php include 'app/views/shares/header.php'; ?>

<style>
    .forgot-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }
    .forgot-card {
        background-color: var(--cyber-card, #161925);
        border: 2px solid var(--cyber-blue, #00f0ff);
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.2);
        padding: 40px;
        max-width: 480px;
        width: 100%;
        position: relative;
    }
    .forgot-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, var(--tgdd-yellow, #fed100), var(--cyber-blue, #00f0ff));
    }
    .forgot-title {
        color: #fff; font-weight: 800; text-transform: uppercase;
        text-align: center; margin-bottom: 10px;
        text-shadow: 0 0 10px rgba(0, 240, 255, 0.5); font-size: 1.6rem;
    }
    .forgot-title span { color: var(--tgdd-yellow, #fed100); }
    .forgot-subtitle { color: #a0aec0; text-align: center; font-size: 13px; margin-bottom: 25px; }
    .form-label { color: #e0e6ed !important; font-weight: 600; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
    .form-label i { color: var(--cyber-blue, #00f0ff); }
    .form-control { background-color: rgba(15, 17, 26, 0.7) !important; border: 1px solid rgba(0, 240, 255, 0.3) !important; color: #fff !important; padding: 12px 16px; border-radius: 8px; }
    .form-control:focus { border-color: var(--cyber-blue, #00f0ff) !important; box-shadow: 0 0 10px rgba(0, 240, 255, 0.4) !important; }
    .btn-cyber-forgot { background: linear-gradient(45deg, #fed100, #ffb700); color: #000 !important; font-weight: 700; text-transform: uppercase; border: none; padding: 14px; border-radius: 8px; width: 100%; margin-top: 15px; box-shadow: 0 4px 15px rgba(254, 209, 0, 0.3); transition: all 0.3s; }
    .btn-cyber-forgot:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(254, 209, 0, 0.6); }
    .redirect-link { text-align: center; margin-top: 20px; font-size: 14px; color: #a0aec0; }
    .redirect-link a { color: var(--cyber-blue, #00f0ff); text-decoration: none; font-weight: 600; }
</style>

<div class="container">
    <div class="forgot-wrapper">
        <div class="forgot-card">
            <h2 class="forgot-title">QUÊN <span>MẬT KHẨU</span></h2>
            <p class="forgot-subtitle">Nhập tên tài khoản của bạn để nhận liên kết khôi phục.</p>
            
            <form action="/account/processForgot" method="POST">
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center fw-bold mb-3" style="border-radius: 8px; font-size: 14px; background-color: rgba(220, 53, 69, 0.2); color: #ff6b6b; border: 1px solid #dc3545;">
                        ❌ <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success mb-3" style="border-radius: 8px; font-size: 13px; background-color: rgba(40, 167, 69, 0.2); color: #2ecc71; border: 1px solid #28a745;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label" for="username"><i class="fas fa-user"></i> Tên đăng nhập (Username)</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Nhập chính xác username..." required />
                </div>

                <button class="btn btn-cyber-forgot" type="submit">
                    <i class="fas fa-paper-plane me-2"></i> Yêu cầu đặt lại mật khẩu
                </button>
                
                <div class="redirect-link">
                    <a href="/account/login"><i class="fas fa-arrow-left me-1"></i> Quay lại Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>