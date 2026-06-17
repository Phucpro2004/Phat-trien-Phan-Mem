<?php include 'app/views/shares/header.php'; ?>

<style>
    .admin-wrapper {
        min-height: 80vh;
        padding: 40px 0;
        color: #fff;
    }

    .admin-card {
        background-color: var(--cyber-card, #161925);
        border: 2px solid var(--cyber-blue, #00f0ff);
        border-radius: 16px;
        box-shadow: 0 0 25px rgba(0, 240, 255, 0.15);
        padding: 30px;
    }

    .admin-title {
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 0 10px rgba(0, 240, 255, 0.4);
        margin-bottom: 30px;
    }

    .admin-title span {
        color: var(--tgdd-yellow, #fed100);
    }

    /* ĐỊNH DẠNG BẢNG CYBERPUNK */
    .cyber-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        margin-top: 10px;
    }

    .cyber-table th {
        background-color: rgba(0, 240, 255, 0.1);
        color: #00f0ff;
        font-weight: 700;
        text-transform: uppercase;
        padding: 15px;
        border-bottom: 2px solid #00f0ff;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .cyber-table tr {
        background-color: rgba(15, 17, 26, 0.6);
        transition: all 0.3s ease;
    }

    .cyber-table tr:hover {
        background-color: rgba(0, 240, 255, 0.05);
        transform: scale(1.005);
        box-shadow: 0 0 10px rgba(0, 240, 255, 0.1);
    }

    .cyber-table td {
        padding: 15px;
        vertical-align: middle;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Định dạng ảnh tròn */
    .table-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #00f0ff;
        box-shadow: 0 0 8px rgba(0, 240, 255, 0.3);
    }

    /* Dropdown lựa chọn phân quyền */
    .select-cyber {
        background-color: #0f111a !important;
        border: 1px solid rgba(0, 240, 255, 0.4) !important;
        color: #fff !important;
        font-size: 13px;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
    }

    .select-cyber:focus {
        border-color: #00f0ff;
        box-shadow: 0 0 8px rgba(0, 240, 255, 0.4);
        outline: none;
    }

    .badge-admin {
        color: #fed100;
        background: rgba(254, 209, 0, 0.15);
        border: 1px solid #fed100;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-user {
        color: #00f0ff;
        background: rgba(0, 240, 255, 0.15);
        border: 1px solid #00f0ff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
    }

    .btn-cyber-danger {
        background: rgba(220, 53, 69, 0.2);
        border: 1px solid #dc3545;
        color: #ea868f;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cyber-danger:hover {
        background: #dc3545;
        color: #fff;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.4);
    }

    .btn-cyber-update {
        background: rgba(25, 135, 84, 0.2);
        border: 1px solid #198754;
        color: #25cff2;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cyber-update:hover {
        background: #198754;
        color: #fff;
        box-shadow: 0 0 10px rgba(25, 135, 84, 0.4);
    }
</style>

<div class="container admin-wrapper">
    <div class="admin-card">
        <h2 class="admin-title"><i class="fas fa-account-cog text-info me-2"></i> QUẢN LÝ <span>NGƯỜI DÙNG</span></h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success bg-opacity-25 text-info border-info mb-4">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger bg-opacity-25 text-danger border-danger mb-4">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <table class="cyber-table text-center">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ảnh đại diện</th>
                <th>Tên đăng nhập</th>
                <th>Họ và Tên</th>
                <th>Quyền hạn</th>
                <th>Trạng thái</th> <th>Thay đổi quyền</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($account as $user): ?>
                <tr>
                    <td class="fw-bold text-secondary">#<?php echo $user->id; ?></td>
                    <td>
                        <?php 
                            $userImg = (!empty($user->avatar) && file_exists('public/uploads/avatars/' . $user->avatar)) 
                                    ? '/public/uploads/avatars/' . $user->avatar 
                                    : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                        ?>
                        <img src="<?php echo $userImg; ?>" alt="Avatar" class="table-avatar">
                    </td>
                    <td class="text-info font-monospace"><?php echo htmlspecialchars($user->username); ?></td>
                    <td><?php echo htmlspecialchars($user->fullname ?? 'Chưa thiết lập'); ?></td>
                    <td>
                        <?php if (strtolower(trim($user->role)) === 'admin'): ?>
                            <span class="badge-admin"><i class="fas fa-crown me-1"></i> ADMIN</span>
                        <?php else: ?>
                            <span class="badge-user"><i class="fas fa-user me-1"></i> USER</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <form action="/admin/account" method="post" class="d-inline">
                            <input type="hidden" name="user_id" value="<?php echo $user->id; ?>">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="current_status" value="<?php echo $user->is_active ?? 1; ?>">
                            
                            <?php if (!isset($user->is_active) || $user->is_active == 1): ?>
                                <button type="submit" class="btn btn-sm btn-outline-success border-success text-emerald fw-bold px-2 py-1" style="font-size: 12px; border-radius: 6px;">
                                    <i class="fas fa-check-circle me-1"></i> Hoạt động
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-sm btn-danger fw-bold px-2 py-1" style="font-size: 12px; border-radius: 6px; box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);">
                                    <i class="fas fa-ban me-1"></i> Đang khóa
                                </button>
                            <?php endif; ?>
                        </form>
                    </td>

                    <td>
                        <form action="/admin/account" method="post" class="d-flex justify-content-center gap-2">
                            <input type="hidden" name="user_id" value="<?php echo $user->id; ?>">
                            <input type="hidden" name="action" value="change_role">
                            <select name="role" class="form-select select-cyber w-auto">
                                <option value="user" <?php echo strtolower(trim($user->role)) !== 'admin' ? 'selected' : ''; ?>>User</option>
                                <option value="admin" <?php echo strtolower(trim($user->role)) === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                            <button type="submit" class="btn-cyber-update"><i class="fas fa-sync-alt"></i></button>
                        </form>
                    </td>
                    
                    <td>
                        <form action="/admin/account" method="post" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?');">
                            <input type="hidden" name="user_id" value="<?php echo $user->id; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn-cyber-danger">
                                <i class="fas fa-trash-alt"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>