
<!-- TRANG GIỎ HÀNG (cart.php) -->
<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Giỏ hàng của bạn</li>
            </ol>
        </nav>
        <h1 class="font-serif text-white m-0"><i class="fas fa-shopping-bag text-warning me-2"></i> Giỏ Hàng Nội Thất Chọn Mua</h1>
    </div>
</div>

<div class="container my-5">
    <?php if (!empty($cart_items)): ?>
        <form action="index.php?action=cart&act=update" method="POST">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="custom-table-box p-3">
                        <div class="table-responsive">
                            <table class="table custom-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>Chất liệu</th>
                                        <th>Đơn giá</th>
                                        <th style="width: 120px;">Số lượng</th>
                                        <th>Thành tiền</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $id_sp => $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" alt="<?= htmlspecialchars($item['ten_sanpham']) ?>" class="rounded-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($item['ten_sanpham']) ?></h6>
                                                        <small class="text-muted"><?= htmlspecialchars($item['tinh_trang']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($item['chat_lieu']) ?></span></td>
                                            <td class="fw-bold"><?= number_format($item['gia_ban'], 0, ',', '.') ?> đ</td>
                                            <td>
                                                <input type="number" name="soluong[<?= $id_sp ?>]" class="form-control form-control-sm text-center" value="<?= $item['soluong'] ?>" min="1" max="10">
                                            </td>
                                            <td class="fw-bold text-danger"><?= number_format($item['thanhtien'], 0, ',', '.') ?> đ</td>
                                            <td>
                                                <a href="index.php?action=cart&act=delete&id=<?= $id_sp ?>" class="text-danger" title="Xóa món đồ này" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="index.php?action=sanpham" class="btn btn-outline-secondary btn-sm rounded-pill">
                                <i class="fas fa-arrow-left me-1"></i> Tiếp tục chọn đồ nội thất
                            </a>
                            <div class="d-flex gap-2">
                                <a href="index.php?action=cart&act=empty" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Bạn có muốn xóa toàn bộ giỏ hàng?')">
                                    <i class="fas fa-trash me-1"></i> Xóa tất cả
                                </a>
                                <button type="submit" class="btn btn-dark btn-sm rounded-pill">
                                    <i class="fas fa-sync-alt me-1"></i> Cập nhật số lượng
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TỔNG KẾT ĐƠN HÀNG -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #ffffff;">
                        <h4 class="font-serif text-dark mb-3"><i class="fas fa-receipt text-warning me-2"></i> Tóm Tắt Đơn Hàng</h4>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tổng số món đồ:</span>
                            <span class="fw-bold"><?= $cart_count ?> sản phẩm</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Chi phí vận chuyển:</span>
                            <span class="text-success fw-bold">Miễn phí (Nội thành)</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold fs-5 text-dark">Tổng trị giá:</span>
                            <span class="fw-bold fs-4 text-danger"><?= number_format($cart_total, 0, ',', '.') ?> VNĐ</span>
                        </div>
                        
                        <div class="p-3 rounded-3 mb-4" style="background: #fff8e6; border: 1px dashed #d4af37;">
                            <div class="d-flex align-items-center text-dark fw-bold mb-1 small">
                                <i class="fas fa-hand-holding-usd text-warning me-2 fs-6"></i> Chính sách đặt cọc giữ đồ gỗ:
                            </div>
                            <div class="text-muted small">
                                Chỉ cần đặt cọc trước từ <strong class="text-dark">20%</strong> (khoảng <strong class="text-danger"><?= number_format(round($cart_total * 0.2), 0, ',', '.') ?> đ</strong>), số tiền còn lại quý khách thanh toán khi xe tải giao hàng và nghiệm thu mộc tại nhà!
                            </div>
                        </div>

                        <a href="index.php?action=hoadon" class="btn btn-warning w-100 fw-bold py-3 text-dark rounded-pill">
                            <i class="fas fa-credit-card me-2"></i> TIẾN HÀNH ĐẶT CỌC & MUA HÀNG
                        </a>
                        
                        <div class="mt-4 p-3 bg-light rounded-3 text-muted small">
                            <p class="mb-1"><i class="fas fa-shield-alt text-success me-1"></i> Đảm bảo an toàn thanh toán 100%</p>
                            <p class="mb-0"><i class="fas fa-truck text-primary me-1"></i> Xe tải chuyên dụng bọc lót chống xước</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="p-5 bg-white rounded-4 shadow-sm">
                <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                <h3 class="font-serif">Giỏ hàng của bạn đang trống</h3>
                <p class="text-muted mb-4">Hãy khám phá các mẫu bàn ghế, tủ kệ, giường cổ độc bản của chúng tôi!</p>
                <a href="index.php?action=sanpham" class="btn btn-warning fw-bold px-4 py-2 rounded-pill text-dark">
                    <i class="fas fa-couch me-2"></i> Xem Đồ Nội Thất Mua Ngay
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
