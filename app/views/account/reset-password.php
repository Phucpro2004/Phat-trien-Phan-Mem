<?php include 'app/views/shares/header.php'; ?>

<style>
    .reset-wrapper { min-height: 70vh; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
    .reset-card { background-color: var(--cyber-card, #161925); border: 2px solid var(--cyber-blue, #00f0ff); border-radius: 16px; box-shadow: 0 0 20px rgba(0, 240, 255, 0.2); padding: 40px; max-width: 480px; width: 100%; position: relative; }
    .reset-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--tgdd-yellow, #fed100), var(--cyber-blue, #00f0ff)); }
    .reset-title { color: #fff; font-weight: 800; text-transform: uppercase; text-align: center; margin-bottom: 25px; text-shadow: 0 0 10px rgba(0, 240, 255, 0.5); font-size: 1.6rem; }
    .reset-title span { color: var(--tgdd-yellow, #fed100); }
    .form-label { color: #e0e6ed !important; font-weight: 600; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
    .form-label i { color: var(--cyber-blue, #00f0ff); }
    .form-control { background-color: rgba(15, 17, 26, 0.7) !important; border: 1px solid rgba(0, 240, 255, 0.3) !important; color: #fff !important; padding: 12px 16px; border-radius: 8px; }
    .btn-cyber-reset { background: linear-gradient(45deg, #fed100, #ffb700); color: #000 !important; font-weight: 700; text-transform: uppercase; border: none; padding: 14px; border-radius: 8px; width: 100%; margin-top: 15px; box-shadow: 0 4px 15px rgba(254, 209, 0, 0.3); }
</style>

<div class="container">
    <div class="reset-wrapper">
        <div class="reset-card">
            <h2 class="reset-title">ĐẶT LẠI <span>MẬT KHẨU</span></h2>
            
            <form action="/account/processReset" method="POST" onsubmit="return checkMatchPassword()">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-lock"></i> Mật khẩu mới</label>
                    <input type="password" id="new_password" name="password" class="form-control" placeholder="Nhập mật khẩu mới..." required />
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-shield-alt"></i> Xác nhận mật khẩu mới</label>
                    <input type="password" id="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu mới..." required />
                    <div id="error-msg" class="text-danger mt-1 fw-bold" style="font-size: 13px; display: none;">❌ Mật khẩu không trùng khớp!</div>
                </div>

                <button class="btn btn-cyber-reset" type="submit">
                    <i class="fas fa-key me-2"></i> Cập nhật mật khẩu mới
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function checkMatchPassword() {
    var p = document.getElementById("new_password").value;
    var cp = document.getElementById("confirm_password").value;
    if(p !== cp) {
        document.getElementById("error-msg").style.display = "block";
        return false;
    }
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>