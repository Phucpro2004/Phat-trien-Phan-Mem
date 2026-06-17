</div> <footer class="mt-5 py-5" style="
    background-color: #0f111a; 
    color: #e0e6ed; 
    border-top: 1px solid rgba(0, 240, 255, 0.2);
    background-image: 
        linear-gradient(rgba(0, 240, 255, 0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 240, 255, 0.02) 1px, transparent 1px);
    background-size: 20px 20px;
    box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12 mb-4 text-start">
                <h5 class="text-uppercase fw-bold" style="color: #00f0ff; text-shadow: 0 0 10px rgba(0, 240, 255, 0.3); font-size: 16px; letter-spacing: 1px;">
                    <i class="fa-solid fa-robot me-2"></i>Quản lý sản phẩm
                </h5>
                <p style="color: #a0aec0; font-size: 14px; line-height: 1.6; margin-top: 15px;">
                    Hệ thống quản lý sản phẩm cao cấp giúp bạn theo dõi, đồng bộ và cập nhật thông tin dữ liệu thời gian thực dễ dàng.
                </p>
            </div>

            <div class="col-lg-3 col-md-6 mb-4 text-start">
                <h5 class="text-uppercase fw-bold" style="color: #00f0ff; text-shadow: 0 0 10px rgba(0, 240, 255, 0.3); font-size: 16px; letter-spacing: 1px;">
                    Liên kết nhanh
                </h5>
                <ul class="list-unstyled mb-0" style="font-size: 14px; margin-top: 15px;">
                    <li class="mb-2">
                    <?php if (isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin'): ?>
    <div class="footer-admin-link mt-2">
        <a href="/admin/account" class="text-danger fw-bold text-decoration-none" style="text-shadow: 0 0 5px rgba(220, 53, 69, 0.3);">
            <i class="fas fa-account-cog me-1"></i> Hệ thống Quản lý Người dùng
        </a>
    </div>
<?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4 text-start">
                <h5 class="text-uppercase fw-bold" style="color: #00f0ff; text-shadow: 0 0 10px rgba(0, 240, 255, 0.3); font-size: 16px; letter-spacing: 1px;">
                    Kết nối hệ thống
                </h5>
                <div class="d-flex gap-3" style="margin-top: 15px;">
                    <a href="#" class="cyber-social-icon" style="color: #fff; background: rgba(0, 240, 255, 0.1); border: 1px solid rgba(0, 240, 255, 0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 4px; transition: all 0.3s;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="cyber-social-icon" style="color: #fff; background: rgba(0, 240, 255, 0.1); border: 1px solid rgba(0, 240, 255, 0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 4px; transition: all 0.3s;"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="cyber-social-icon" style="color: #fff; background: rgba(0, 240, 255, 0.1); border: 1px solid rgba(0, 240, 255, 0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 4px; transition: all 0.3s;"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center pt-4 mt-4" style="border-top: 1px solid rgba(255, 255, 255, 0.05); font-size: 13px; color: #718096;">
        <p class="mb-0">© <?php echo date('Y'); ?> <span style="color: #00f0ff;">Quản lý sản phẩm</span>. Toàn bộ hệ thống đã được mã hóa.</p>
    </div>
</footer>

<style>
    .transition-link {
        transition: all 0.2s ease-in-out;
    }
    .transition-link:hover {
        color: #00f0ff !important;
        padding-left: 5px;
        text-shadow: 0 0 8px rgba(0, 240, 255, 0.6);
    }
    .cyber-social-icon:hover {
        background: #00f0ff !important;
        color: #000 !important;
        box-shadow: 0 0 12px var(--cyber-blue);
        transform: translateY(-2px);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"></script>
</body>
</html>