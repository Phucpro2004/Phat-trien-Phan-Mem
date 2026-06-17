<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold text-light" style="text-shadow: 0 0 10px rgba(0, 240, 255, 0.3);">
            🛠️ Hệ thống Quản lý Sản phẩm
        </h2>
        <a href="/Product/add" class="btn btn-info font-weight-bold px-4 py-2 shadow-sm">
            ➕ Thêm sản phẩm mới
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-lg overflow-hidden bg-dark text-light">
        <div class="table-responsive">
            <table class="table table-hover table-dark align-middle mb-0 text-center">
                <thead class="bg-secondary text-uppercase" style="font-size: 13px; letter-spacing: 0.5px; color: #00f0ff;">
                    <tr>
                        <th scope="col" style="width: 80px;">ID</th>
                        <th scope="col" style="width: 120px;">Hình ảnh</th>
                        <th scope="col" class="text-left">Tên sản phẩm</th>
                        <th scope="col" style="width: 180px;">Giá bán</th>
                        <th scope="col" style="width: 200px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($product)): ?>
                        <?php foreach ($product as $product): ?>
                            <tr>
                                <td class="font-weight-bold text-secondary"><?php echo $product->id; ?></td>
                                
                                <td>
                                    <?php if (!empty($product->image)): ?>
                                        <img src="/<?php echo $product->image; ?>" alt="Product" class="img-thumbnail bg-transparent border-secondary" style="max-height: 60px; object-fit: contain;">
                                    <?php else: ?>
                                        <img src="/uploads/default.png" alt="No Image" class="img-thumbnail" style="max-height: 60px;">
                                    <?php endif; ?>
                                </td>
                                
                                <td class="text-left font-weight-bold text-white">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                
                                <td class="text-danger font-weight-bold">
                                    <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                                </td>
                                
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-warning font-weight-bold px-3 mr-2 rounded">
                                            📝 Sửa
                                        </a>
                                        <a href="/Product/delete/<?php echo $product->id; ?>" 
                                           class="btn btn-sm btn-danger font-weight-bold px-3 rounded"
                                           onclick="return confirm('Bạn chắc chắn có muốn xóa sản phẩm này không?');">
                                            🗑️ Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-4 text-muted">Kho hàng trống, hiện chưa có sản phẩm nào!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>