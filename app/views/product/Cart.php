<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4 font-weight-bold">🛒 Giỏ hàng của bạn</h1>

    <?php if (!empty($cart)): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-lg p-3">
                    <?php 
                    $totalPrice = 0;
                    foreach ($cart as $id => $item): 
                        $itemSubtotal = $item['price'] * $item['quantity'];
                        $totalPrice += $itemSubtotal;
                    ?>
                        <div class="row align-items-center py-3 border-bottom no-gutters">
                            <div class="col-md-2 col-3 text-center">
                                <?php if (!empty($item['image'])): ?>
                                    <img src="/<?php echo $item['image']; ?>" alt="iPhone Image" class="img-fluid rounded" style="max-height: 100px; object-fit: contain;">
                                <?php else: ?>
                                    <img src="/uploads/default.png" alt="No Image" class="img-fluid rounded" style="max-height: 100px;">
                                <?php endif; ?>
                            </div>

                            <div class="col-md-5 col-9 pl-3">
                                <h5 class="font-weight-bold mb-1 text-dark">
                                    <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </h5>
                                <p class="text-muted small mb-2">🔥 Phiên bản chính hãng VN/A</p>
                                
                                <div class="custom-control custom-checkbox small text-secondary">
                                    <input type="checkbox" class="custom-control-input" id="insurance-<?php echo $id; ?>">
                                    <label class="custom-control-label" for="insurance-<?php echo $id; ?>">Bảo hành vàng 2 năm (+1.290.000đ)</label>
                                </div>
                            </div>

                            <div class="col-md-5 col-12 mt-3 mt-md-0 d-flex align-items-center justify-content-between">
                                
                                <div class="d-flex align-items-center bg-light rounded border">
                                    <a href="/Product/updateCartQuantity/<?php echo $id; ?>/decrease" class="btn btn-sm btn-link text-dark font-weight-bold text-decoration-none px-3">-</a>
                                    <span class="mx-1 font-weight-bold text-secondary"><?php echo $item['quantity']; ?></span>
                                    <a href="/Product/updateCartQuantity/<?php echo $id; ?>/increase" class="btn btn-sm btn-link text-dark font-weight-bold text-decoration-none px-3">+</a>
                                </div>

                                <div class="d-flex align-items-center ml-auto">
                                    <div class="text-right mr-4" style="min-width: 140px;">
                                        <span class="text-danger font-weight-bold d-block" style="font-size: 16px;">
                                            <?php echo number_format($itemSubtotal, 0, ',', '.'); ?> VND
                                        </span>
                                        <small class="text-muted">(<?php echo number_format($item['price'], 0, ',', '.'); ?> / cái)</small>
                                    </div>

                                    <div>
                                        <a href="/Product/removeFromCart/<?php echo $id; ?>" 
                                           class="btn btn-sm btn-outline-danger border-0" 
                                           onclick="return confirm('Bạn muốn xóa sản phẩm này khỏi giỏ hàng?');"
                                           title="Xóa sản phẩm">
                                            ❌ Xóa
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4">
                    <a href="/Product" class="btn btn-outline-dark font-weight-bold">
                        ⬅️ Tiếp tục mua sắm
                    </a>
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card shadow-sm border-0 rounded-lg p-3 mb-3">
                    <h6 class="font-weight-bold mb-3">🏷️ Mã giảm giá / Ưu đãi</h6>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Nhập mã (Ví dụ: IPHONE17)">
                        <div class="input-group-append">
                            <button class="btn btn-dark px-3" type="button">Áp dụng</button>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-lg p-3 bg-light">
                    <h6 class="font-weight-bold border-bottom pb-2 mb-3">Thông tin đơn hàng</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="font-weight-bold"><?php echo number_format($totalPrice, 0, ',', '.'); ?> VND</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Giảm giá trực tiếp:</span>
                        <span class="text-success font-weight-bold">- 0 VND</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="font-weight-bold" style="font-size: 18px;">Tổng tiền hàng:</span>
                        <span class="text-danger font-weight-bold" style="font-size: 20px;">
                            <?php echo number_format($totalPrice, 0, ',', '.'); ?> VND
                        </span>
                    </div>

                    <a href="/Product/checkout" class="btn btn-danger btn-block btn-lg font-weight-bold mt-4 shadow-sm py-3" style="letter-spacing: 0.5px;">
                        TIẾN HÀNH THANH TOÁN ĐÂY 🚀
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5 card shadow-sm border-0 rounded-lg">
            <span style="font-size: 60px; display: block;" class="mb-3">🛒</span>
            <h4 class="text-muted mb-4">Giỏ hàng của bạn đang trống!</h4>
            <div>
                <a href="/Product" class="btn btn-primary btn-lg font-weight-bold px-4">Quay lại mua sắm iPhone</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>