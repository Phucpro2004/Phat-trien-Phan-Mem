<?php include 'app/views/shares/header.php'; ?>

<?php
// LOGIC TỰ ĐỘNG TÍNH TOÁN LẠI TỔNG TIỀN NẾU CONTROLLER CHƯA TRUYỀN BIẾN TOTAL SANG
$totalCartPrice = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        // Tự động tính: Giá sản phẩm nhân số lượng
        $totalCartPrice += $item['price'] * $item['quantity'];
    }
} else if (isset($total)) {
    // Nếu Controller đã tính sẵn và truyền biến $total sang View
    $totalCartPrice = $total;
}
?>

<div class="container-fluid my-5 px-4 text-light">
    <div class="mb-5 text-start border-bottom pb-3" style="border-color: rgba(0, 240, 255, 0.25) !important;">
        <h2 class="fw-bold text-uppercase" style="color: #00f0ff; text-shadow: 0 0 15px rgba(0, 240, 255, 0.4); letter-spacing: 1px; font-size: 28px;">
            <i class="fa-solid fa-bag-shopping me-3"></i>Đơn hàng thanh toán
        </h2>
        <p style="color: #e2e8f0; font-size: 16px; margin-bottom: 0; font-weight: 500;">Hoàn thiện nhanh 3 bước để sở hữu ngay siêu phẩm iPhone mới.</p>
    </div>

    <form method="POST" action="/Product/processCheckout">
        <div class="row g-4">
            
            <div class="col-xl-4 col-lg-6">
                <div class="card p-4 h-100 border-0 rounded-4 shadow-lg custom-checkout-card" style="background-color: #0f111a;">
                    <h5 class="fw-bold mb-4 pb-2 text-white text-start card-step-title" style="font-size: 19px;">
                        <span class="badge bg-info text-dark me-2 px-3 py-2">1</span> Thông tin người mua
                    </h5>

                    <div class="mb-3 text-start">
                        <label for="name" class="form-label custom-input-label">Họ và tên người nhận *</label>
                        <div class="input-group">
                            <span class="input-group-text custom-addon"><i class="fa-solid fa-user"></i></span>
                            <input type="text" id="name" name="name" class="form-control custom-input" placeholder="Nguyễn Văn A" required>
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label for="phone" class="form-label custom-input-label">Số điện thoại *</label>
                        <div class="input-group">
                            <span class="input-group-text custom-addon"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" id="phone" name="phone" class="form-control custom-input" placeholder="0912345678" required>
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label for="email" class="form-label custom-input-label">Địa chỉ Email</label>
                        <div class="input-group">
                            <span class="input-group-text custom-addon"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control custom-input" placeholder="name@example.com">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4 text-start">
                            <label class="form-label custom-input-label">Tỉnh / Thành *</label>
                            <select class="form-select custom-input select-cyber" name="province" required>
                                <option value="">Chọn...</option>
                                <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                            </select>
                        </div>
                        <div class="col-4 text-start">
                            <label class="form-label custom-input-label">Quận / Huyện *</label>
                            <select class="form-select custom-input select-cyber" name="district" required>
                                <option value="">Chọn...</option>
                                <option value="Quận 1">Quận 1</option>
                                <option value="Cầu Giấy">Quận Cầu Giấy</option>
                            </select>
                        </div>
                        <div class="col-4 text-start">
                            <label class="form-label custom-input-label">Phường / Xã *</label>
                            <select class="form-select custom-input select-cyber" name="ward" required>
                                <option value="">Chọn...</option>
                                <option value="Phường 5">Phường 5</option>
                                <option value="Dịch Vọng">Dịch Vọng</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0 text-start">
                        <label for="address" class="form-label custom-input-label">Địa chỉ nhận hàng (Số nhà, đường...) *</label>
                        <div class="input-group">
                            <span class="input-group-text custom-addon align-items-start pt-2"><i class="fa-solid fa-location-dot"></i></span>
                            <textarea id="address" name="address" class="form-control custom-input" rows="2" placeholder="Ví dụ: 123 Đường ABC..." required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6">
                <div class="card p-4 h-100 border-0 rounded-4 shadow-lg custom-checkout-card" style="background-color: #0f111a;">
                    <h5 class="fw-bold mb-4 pb-2 text-white text-start card-step-title" style="font-size: 19px;">
                        <span class="badge bg-info text-dark me-2 px-3 py-2">2</span> Vận chuyển & Thanh toán
                    </h5>

                    <div class="mb-4 text-start">
                        <label class="form-label custom-input-label d-block mb-2">Hình thức giao hàng</label>
                        
                        <div class="custom-radio-wrapper mb-2">
                            <input class="form-check-input d-none" type="radio" name="shipping_method" id="ship_home" value="home" checked>
                            <label class="custom-radio-label d-flex align-items-center p-3" for="ship_home">
                                <i class="fa-solid fa-truck me-3 fs-4 radio-icon"></i>
                                <div>
                                    <div class="fw-bold text-white fs-6">Giao tận nơi tiêu chuẩn</div>
                                    <div style="color: #cbd5e1; font-size: 13px; font-weight: 500;">Chuyển phát nhanh tới tận cửa nhà bạn</div>
                                </div>
                            </label>
                        </div>

                        <div class="custom-radio-wrapper">
                            <input class="form-check-input d-none" type="radio" name="shipping_method" id="ship_store" value="store">
                            <label class="custom-radio-label d-flex align-items-center p-3" for="ship_store">
                                <i class="fa-solid fa-shop me-3 fs-4 radio-icon"></i>
                                <div>
                                    <div class="fw-bold text-white fs-6">Nhận tại cửa hàng Store</div>
                                    <div style="color: #cbd5e1; font-size: 13px; font-weight: 500;">Trải nghiệm máy trực tiếp tại hệ thống cửa hàng</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-0 text-start">
                        <label class="form-label custom-input-label d-block mb-2">Hình thức thanh toán</label>
                        
                        <div class="custom-radio-wrapper mb-2">
                            <input class="form-check-input d-none" type="radio" name="payment_method" id="pay_cod" value="COD" checked>
                            <label class="custom-radio-label d-flex align-items-center p-3" for="pay_cod">
                                <i class="fa-solid fa-money-bill-wave me-3 fs-4 radio-icon-alt"></i>
                                <div>
                                    <div class="fw-bold text-white fs-6">Trả tiền khi nhận hàng (COD)</div>
                                    <div style="color: #cbd5e1; font-size: 13px; font-weight: 500;">Kiểm tra máy rồi thanh toán tiền mặt</div>
                                </div>
                            </label>
                        </div>

                        <div class="custom-radio-wrapper">
                            <input class="form-check-input d-none" type="radio" name="payment_method" id="pay_bank" value="BANK">
                            <label class="custom-radio-label d-flex align-items-center p-3" for="pay_bank">
                                <i class="fa-solid fa-building-columns me-3 fs-4 radio-icon-alt"></i>
                                <div>
                                    <div class="fw-bold text-white fs-6">Chuyển khoản Ngân hàng / Quét QR</div>
                                    <div style="color: #cbd5e1; font-size: 13px; font-weight: 500;">Xử lý tự động nhanh chóng bằng mã QR ngân hàng</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-12">
                <div class="card p-4 h-100 border-0 rounded-4 shadow-lg custom-checkout-card" style="background-color: #0f111a; border: 1px solid rgba(255, 71, 87, 0.2) !important;">
                    <h5 class="fw-bold mb-4 pb-2 text-white text-start card-step-title" style="border-color: rgba(255, 71, 87, 0.3) !important; font-size: 19px;">
                        <span class="badge bg-danger text-white me-2 px-3 py-2">3</span> Tóm tắt đơn hàng
                    </h5>

                    

                    <div class="order-summary-box mb-4 text-start">
                        <div class="d-flex justify-content-between mb-3 fs-6">
                            <span style="color: #cbd5e1; font-weight: 500;">Tổng tiền hàng:</span>
                            <span class="text-white fw-bold"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?> VND</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fs-6">
                            <span style="color: #cbd5e1; font-weight: 500;">Phí vận chuyển:</span>
                            <span class="text-success fw-bold">Miễn phí 🚚</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fs-6">
                            <span style="color: #cbd5e1; font-weight: 500;">Khuyến mãi / Giảm giá:</span>
                            <span class="text-warning fw-bold">- 0 VND</span>
                        </div>
                        <hr style="border-color: rgba(255,255,255,0.2);">
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-white" style="font-size: 18px;">Thành tiền:</span>
                            <span class="fw-bold" style="color: #ff4757; text-shadow: 0 0 12px rgba(255, 71, 87, 0.4); font-size: 24px;">
                                <?php echo number_format($totalCartPrice, 0, ',', '.'); ?> VND
                            </span>
                        </div>
                    </div>

                    <div class="p-3 mb-4 rounded text-start" style="background: rgba(0, 240, 255, 0.05); border: 1px solid rgba(0, 240, 255, 0.2); font-size: 14px; line-height: 1.5;">
                        <span class="text-info fw-bold"><i class="fa-solid fa-shield-halved me-2"></i> Bảo mật hệ thống:</span> 
                        <span style="color: #e2e8f0; font-weight: 500;">Toàn bộ quá trình trao đổi dữ liệu thanh toán đã được mã hóa an toàn bảo mật tuyệt đối.</span>
                    </div>

                    <input type="hidden" name="total_amount" value="<?php echo $totalCartPrice; ?>">

                    <div class="d-grid gap-3 mt-auto">
                    <form action="/Product/processCheckout" method="POST">
    
    <button type="submit" class="btn btn-info w-100 fw-bold">ĐẶT HÀNG NGAY</button>
</form>

                        <a href="/Product/cart" class="btn btn-outline-secondary py-2 fw-bold text-uppercase btn-back" style="font-size: 14px;">
                            <i class="fa-solid fa-arrow-left me-2"></i> Quay về giỏ hàng
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<style>
    .custom-checkout-card {
        border: 1px solid rgba(0, 240, 255, 0.2) !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5) !important;
    }
    .custom-input-label {
        font-size: 14px;
        font-weight: 600;
        color: #e2e8f0 !important;
        letter-spacing: 0.3px;
        margin-bottom: 6px;
    }
    .custom-input {
        background-color: #141724 !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 500;
        padding: 12px 14px;
    }
    .select-cyber {
        border-radius: 8px !important;
        padding-right: 30px;
    }
    .custom-input::placeholder {
        color: #64748b !important;
    }
    .custom-input:focus {
        background-color: #1a1e2e !important;
        border-color: #00f0ff !important;
        box-shadow: 0 0 12px rgba(0, 240, 255, 0.35) !important;
        color: #fff !important;
    }
    .custom-addon {
        background-color: #1a1e2e !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #94a3b8 !important;
        font-size: 16px;
    }
    .custom-radio-label {
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        background-color: rgba(255, 255, 255, 0.01);
    }
    .custom-radio-wrapper input[type="radio"]:checked + .custom-radio-label {
        border-color: #00f0ff !important;
        background: rgba(0, 240, 255, 0.08) !important;
        box-shadow: 0 0 10px rgba(0, 240, 255, 0.15);
    }
    .order-summary-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 22px;
        border-radius: 12px;
    }
    .checkout-btn-cyber {
        background-color: #00f0ff !important;
        box-shadow: 0 4px 20px rgba(0, 240, 255, 0.4) !important;
        border: none !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        border-radius: 8px !important;
    }
    .checkout-btn-cyber:hover {
        background-color: #00d8e6 !important;
        box-shadow: 0 0 28px rgba(0, 240, 255, 0.7) !important;
    }
    .btn-back {
        border-radius: 8px !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #e2e8f0 !important;
        font-weight: 600;
    }
    .btn-back:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.5) !important;
    }

    /* CSS CHO KHOẢNG HIỂN THỊ DANH SÁCH SẢN PHẨM */
    .checkout-product-list {
        max-height: 240px; 
        overflow-y: auto; 
        background: rgba(255, 255, 255, 0.02); 
        border: 1px solid rgba(255, 255, 255, 0.06); 
        padding: 16px; 
        border-radius: 12px;
    }
    .style-product-item {
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }
    .style-product-item:last-child {
        border-bottom: none !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }
    /* Thanh cuộn scrollbar */
    .checkout-product-list::-webkit-scrollbar {
        width: 5px;
    }
    .checkout-product-list::-webkit-scrollbar-track {
        background: transparent;
    }
    .checkout-product-list::-webkit-scrollbar-thumb {
        background: rgba(0, 240, 255, 0.2);
        border-radius: 4px;
    }
    .checkout-product-list::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 240, 255, 0.5);
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>