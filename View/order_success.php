<!-- THÔNG BÁO ĐẶT HÀNG THÀNH CÔNG (order_success.php) -->
<div class="container my-5 text-center">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-5" style="background: #ffffff;">
                <div class="brand-icon mx-auto mb-4" style="width: 80px; height: 80px; font-size: 2.2rem; background: var(--success-emerald); color: #ffffff;">
                    <i class="fas fa-check"></i>
                </div>
                
                <h2 class="font-serif text-dark mb-2">Đặt Hàng Thành Công!</h2>
                <p class="text-muted mb-4">Cảm ơn quý khách đã tin tưởng và lựa chọn sưu tầm tác phẩm nội thất gỗ quý tại Mộc Cổ Xưa.</p>

                <div class="p-4 rounded-3 text-start mb-4" style="background: var(--bg-warm-light); border: 1px solid var(--border-wood);">
                    <div class="row g-2 mb-2">
                        <div class="col-sm-6"><span class="text-muted">Mã đơn hàng:</span> <strong class="text-danger">#HD-<?= str_pad($order['id_hoadon'], 5, '0', STR_PAD_LEFT) ?></strong></div>
                        <div class="col-sm-6"><span class="text-muted">Ngày đặt:</span> <strong><?= date('d/m/Y H:i', strtotime($order['ngay_dat'])) ?></strong></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-sm-6"><span class="text-muted">Người nhận:</span> <strong><?= htmlspecialchars($order['ten_nguoi_nhan']) ?></strong></div>
                        <div class="col-sm-6"><span class="text-muted">Số điện thoại:</span> <strong><?= htmlspecialchars($order['dien_thoai_nhan']) ?></strong></div>
                    </div>
                    <div class="mb-2"><span class="text-muted">Địa chỉ nhận hàng:</span> <strong><?= htmlspecialchars($order['dia_chi_nhan']) ?></strong></div>
                    <div class="mb-2"><span class="text-muted">Phương thức thanh toán:</span> <span class="badge bg-warning text-dark"><?= htmlspecialchars($order['phuong_thuc_tt']) ?></span></div>
                    
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Tổng giá trị đơn hàng:</span>
                            <span class="fw-bold text-dark"><?= number_format($order['tong_tien'], 0, ',', '.') ?> VNĐ</span>
                        </div>
                        <?php if (isset($order['tien_coc']) && (float)$order['tien_coc'] > 0 && (float)$order['tien_coc'] < (float)$order['tong_tien']): ?>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-danger"><i class="fas fa-hand-holding-usd me-1"></i> Số tiền cần đặt cọc trước:</span>
                                <span class="fs-5 fw-bold text-danger"><?= number_format($order['tien_coc'], 0, ',', '.') ?> VNĐ</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted"><i class="fas fa-truck me-1"></i> Còn lại thanh toán khi nhận xe tải (COD):</span>
                                <span class="fw-bold text-dark"><?= number_format($order['con_lai'], 0, ',', '.') ?> VNĐ</span>
                            </div>
                        <?php else: ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-dark">Tổng tiền thanh toán:</span>
                                <span class="fs-4 fw-bold text-danger"><?= number_format($order['tong_tien'], 0, ',', '.') ?> VNĐ</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (stripos($order['phuong_thuc_tt'], 'Chuyển khoản') !== false): 
                    $transfer_amount = ((float)($order['tien_coc'] ?? 0) > 0) ? (float)$order['tien_coc'] : (float)$order['tong_tien'];
                ?>
                    <div class="p-3 bg-light rounded-3 text-start mb-4 border" style="background: #fdfaf5 !important; border: 1.5px solid #ebd9c8 !important;">
                        <h6 class="fw-bold text-dark mb-2"><i class="fas fa-university text-warning me-2"></i> Thông Tin Chuyển Khoản Ngân Hàng Xác Nhận Cọc:</h6>
                        <p class="small mb-1">Ngân hàng: <strong>MB BANK (Ngân hàng Quân Đội)</strong></p>
                        <p class="small mb-1">Số tài khoản: <strong class="text-danger fs-6">8888.9999.6868</strong></p>
                        <p class="small mb-1">Chủ tài khoản: <strong>CONG TY CO PHAN MOC CO XUA</strong></p>
                        <p class="small mb-1">Số tiền cần chuyển: <strong class="text-danger fs-6"><?= number_format($transfer_amount, 0, ',', '.') ?> VNĐ</strong> (<?= ((float)($order['tien_coc'] ?? 0) > 0 && (float)$order['tien_coc'] < (float)$order['tong_tien']) ? 'Tiền cọc giữ món đồ' : 'Toàn bộ đơn hàng' ?>)</p>
                        <p class="small mb-0">Nội dung chuyển khoản: <strong class="text-primary">COC HD<?= $order['id_hoadon'] ?></strong></p>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-3">
                    <a href="index.php?action=profile&tab=orders" class="btn btn-dark rounded-pill px-4 py-2">
                        <i class="fas fa-receipt me-1"></i> Xem Đơn Hàng Của Tôi
                    </a>
                    <a href="index.php?action=home" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                        <i class="fas fa-home me-1"></i> Trở Về Trang Chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
