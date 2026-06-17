<?php include 'app/views/shares/header.php'; ?>

<style>
    .profile-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .profile-card {
        background-color: var(--cyber-card, #161925);
        border: 2px solid var(--cyber-blue, #00f0ff);
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.2);
        padding: 40px;
        max-width: 520px;
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    .profile-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--tgdd-yellow, #fed100), var(--cyber-blue, #00f0ff));
    }

    .profile-title {
        color: #fff;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-align: center;
        margin-bottom: 25px;
        text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        font-size: 1.8rem;
    }

    .profile-title span {
        color: var(--tgdd-yellow, #fed100);
    }

    /* KHU VỰC THIẾT KẾ KHUNG ẢNH ĐẠI DIỆN TRÒN CYBER */
    .avatar-container {
        text-align: center;
        position: relative;
        margin-bottom: 25px;
    }

    .avatar-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--cyber-blue, #00f0ff);
        box-shadow: 0 0 15px rgba(0, 240, 255, 0.5);
        background-color: #0f111a;
        transition: transform 0.3s ease;
    }

    .avatar-preview:hover {
        transform: scale(1.05);
    }

    .avatar-upload-btn {
        margin-top: 10px;
        display: inline-block;
    }

    /* Custom nút chọn file ẩn đi giao diện mặc định xấu của trình duyệt */
    .file-input-label {
        background: rgba(0, 240, 255, 0.1);
        border: 1px dashed var(--cyber-blue, #00f0ff);
        color: var(--cyber-blue, #00f0ff);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-input-label:hover {
        background: var(--cyber-blue, #00f0ff);
        color: #000;
        box-shadow: 0 0 10px rgba(0, 240, 255, 0.4);
    }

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

    .form-control {
        background-color: rgba(15, 17, 26, 0.7) !important;
        border: 1px solid rgba(0, 240, 255, 0.3) !important;
        color: #fff !important;
        padding: 12px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background-color: rgba(15, 17, 26, 0.9) !important;
        border-color: var(--cyber-blue, #00f0ff) !important;
        box-shadow: 0 0 10px rgba(0, 240, 255, 0.4) !important;
        outline: none;
    }

    .form-control:disabled, .form-control[readonly] {
        background-color: rgba(40, 44, 63, 0.4) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #a0aec0 !important;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid #00f0ff;
        color: #00f0ff;
        background: rgba(0, 240, 255, 0.1);
    }

    .role-badge.admin {
        border-color: #fed100;
        color: #fed100;
        background: rgba(254, 209, 0, 0.1);
    }

    .btn-cyber-save {
        background: linear-gradient(45deg, #00f0ff, #00a8ff);
        color: #000 !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        padding: 14px;
        border-radius: 8px;
        width: 100%;
        margin-top: 15px;
        box-shadow: 0 4px 15px rgba(0, 240, 255, 0.3);
        transition: all 0.3s ease;
    }

    .btn-cyber-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 240, 255, 0.6);
    }

    .btn-cyber-back {
        background: transparent;
        color: #a0aec0 !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 12px;
        border-radius: 8px;
        width: 100%;
        margin-top: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
</style>

<div class="container">
    <div class="profile-wrapper">
        <div class="profile-card">
            <h2 class="profile-title"><i class="fa-solid fa-user-gear text-info"></i> THÔNG TIN <span>TÀI KHOẢN</span></h2>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success text-center fw-bold mb-4" style="border-radius: 8px; font-size: 14px; background-color: rgba(25, 135, 84, 0.2); color: #25cff2; border: 1px solid #198754;">
                    ✅ <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger text-center fw-bold mb-4" style="border-radius: 8px; font-size: 14px; background-color: rgba(220, 53, 69, 0.2); color: #ea868f; border: 1px solid #dc3545;">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="/account/profile" method="post" enctype="multipart/form-data">
                
                <div class="avatar-container">
                    <?php 
                    // Kiểm tra nếu tài khoản có ảnh đại diện thì load ra, không thì dùng ảnh mặc định
                    $avatarPath = (!empty($account->avatar) && file_exists('public/uploads/avatars/' . $account->avatar)) 
                        ? '/public/uploads/avatars/' . $account->avatar 
                        : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                    ?>
                    <img id="previewImg" src="<?php echo $avatarPath; ?>" alt="Avatar" class="avatar-preview">
                    <div class="avatar-upload-btn">
                        <label for="avatar" class="file-input-label">
                            <i class="fas fa-camera me-1"></i> Thay đổi ảnh đại diện
                        </label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" style="display: none;" onchange="previewFile(this);" />
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-fingerprint"></i> ID Hệ thống</label>
                    <input type="text" class="form-control" value="#<?php echo htmlspecialchars($account->id); ?>" readonly disabled />
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user"></i> Tên đăng nhập (Username)</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($account->username); ?>" readonly disabled />
                </div>
                
                <div class="mb-3">
                    <label class="form-label" for="fullname"><i class="fas fa-id-card"></i> Họ và Tên (Full Name)</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" 
                           value="<?php echo htmlspecialchars($account->fullname); ?>" required placeholder="Nhập họ và tên mới của bạn..." />
                </div>

                <div class="mb-4">
                    <label class="form-label d-block mb-2"><i class="fas fa-user-shield"></i> Quyền hạn hệ thống</label>
                    <div class="mt-2">
                        <?php if (strtolower(trim($account->role)) === 'admin'): ?>
                            <span class="role-badge admin"><i class="fas fa-crown me-1"></i> Quản trị viên (Admin)</span>
                        <?php else: ?>
                            <span class="role-badge"><i class="fas fa-shopping-bag me-1"></i> Khách hàng (User)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <button class="btn btn-cyber-save" type="submit">
                    <i class="fas fa-save me-2"></i> Lưu thay đổi hồ sơ
                </button>

                <a href="/product" class="btn-cyber-back">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại mua sắm
                </a>
            </form>

        </div>
    </div>
</div>

<script>
function previewFile(input){
    var file = input.files[0];
    if(file){
        var reader = new FileReader();
        reader.onload = function(){
            document.getElementById("previewImg").src = reader.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>