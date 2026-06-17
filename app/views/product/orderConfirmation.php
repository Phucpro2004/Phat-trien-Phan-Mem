<?php include 'app/views/shares/header.php'; ?>

<div class="container-fluid py-5" style="background-color: #111c24; min-height: 75vh; color: #ffffff; font-family: sans-serif;">
    <div class="container">
        
        <div class="text-center mb-5">
            <div class="display-3 mb-2">🎉</div>
            <h1 class="fw-bold mb-3" style="letter-spacing: 1px; color: #00e5ff;">
                ĐẶT HÀNG THÀNH CÔNG!
            </h1>
            <p class="text-light fs-5 mx-auto" style="max-width: 650px; opacity: 0.95;">
                Cảm ơn bạn đã tin tưởng chọn mua sản phẩm tại <span class="fw-bold" style="color: #ffda00;">IPHONE STORE</span>. Đơn hàng của bạn đã được tiếp nhận thành công.
            </p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-9">
                <div class="card border-0 shadow-lg" style="background-color: #16222f; border-radius: 12px;">
                    
                    <div class="card-header border-bottom border-secondary py-3 d-flex align-items-center justify-content-between" style="background-color: #1c2d3d; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                        <h5 class="m-0 fw-bold text-uppercase d-flex align-items-center" style="color: #00e5ff; gap: 8px;">
                            🛒 Chi tiết mặt hàng đã mua
                        </h5>
                        <span class="badge bg-success px-3 py-2 fw-bold" style="border-radius: 6px;">Đã xác nhận</span>
                    </div>

                    <div class="card-body p-0" style="background-color: #16222f;">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover m-0 align-middle text-white" style="--bs-table-bg: #16222f; --bs-table-hover-bg: #1d2d3f;">
                                <thead style="border-bottom: 2px solid #2d4154;">
                                    <tr class="text-uppercase fs-7" style="letter-spacing: 0.5px;">
                                        <th scope="col" class="ps-4 py-3 text-muted" style="width: 20%;">Hình ảnh</th>
                                        <th scope="col" class="py-3 text-muted" style="width: 45%;">Tên sản phẩm</th>
                                        <th scope="col" class="py-3 text-center text-muted" style="width: 15%;">Số lượng</th>
                                        <th scope="col" class="pe-4 py-3 text-end text-muted" style="width: 20%;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $totalOrderPrice = 0;
                                    
                                    // Kiểm tra xem biến dữ liệu đơn hàng từ Controller truyền qua có hợp lệ không
                                    if (!empty($orderedItems) && is_array($orderedItems)): 
                                        foreach ($orderedItems as $item): 
                                            // Ép kiểu về mảng nếu Controller truyền sang dạng danh sách Đối tượng (Object)
                                            if (is_object($item)) {
                                                $item = (array) $item;
                                            }

                                            // Đọc các thông tin sản phẩm và tính toán số tiền
                                            $price = isset($item['price']) ? $item['price'] : 0;
                                            $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
                                            $subtotal = $price * $quantity;
                                            $totalOrderPrice += $subtotal;
                                            
                                            $name = isset($item['name']) ? $item['name'] : 'Sản phẩm Apple';
                                            $image = isset($item['image']) ? $item['image'] : 'default.png';
                                    ?>
                                        <tr style="border-bottom: 1px solid #2d4154;">
                                            <td class="ps-4 py-3">
                                                <img src="/<?= ltrim($image, '/'); ?>" alt="<?= $name; ?>" style="width: 65px; height: 65px; object-fit: contain; background: #ffffff; border-radius: 8px; padding: 4px;">
                                            </td>
                                            <td class="py-3 fw-bold text-white fs-6">
                                                <?= $name; ?>
                                            </td>
                                            <td class="py-3 text-center fw-bold fs-5" style="color: #00e5ff;">
                                                <?= $quantity; ?>
                                            </td>
                                            <td class="pe-4 py-3 text-end fw-bold fs-6" style="color: #ff5252;">
                                                <?= number_format($subtotal, 0, ',', '.'); ?> VND
                                            </td>
                                        </tr>
                                    <?php 
                                        endforeach; 
                                    else: 
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5" style="color: #a0aec0;">
                                                <p class="m-0 text-warning fw-semibold">Không tìm thấy dữ liệu sản phẩm vừa mua.</p>
                                                <small class="text-muted">Vui lòng kiểm tra lại quá trình đồng bộ Session tại Controller.</small>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <?php if ($totalOrderPrice > 0): ?>
                    <div class="card-footer border-top border-secondary p-4 d-flex justify-content-between align-items-center" style="background-color: #1c2d3d; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                        <span class="fs-5 fw-bold" style="color: #e2e8f0;">Tổng thanh toán:</span>
                        <span class="fs-3 fw-bold" style="color: #ff5252;"><?= number_format($totalOrderPrice, 0, ',', '.'); ?> VND</span>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="/Product" class="btn btn-lg px-5 py-3 fw-bold text-uppercase" style="background: #00e5ff; color: #111c24; border: none; border-radius: 30px; font-size: 1rem; transition: all 0.2s ease-in-out;">
                Tiếp tục mua sắm
            </a>
        </div>

    </div>
</div>

<style>
    .btn:hover {
        background: #00b3cc !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 229, 255, 0.3);
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>