<!-- TRANG ĐẶT HÀNG, TÍNH CƯỚC BẢN ĐỒ & THANH TOÁN SANDBOX (order.php) -->
<!-- Leaflet Map CSS & Canvas Confetti -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="index.php?action=cart" class="text-warning">Giỏ hàng</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Xác nhận đặt hàng</li>
            </ol>
        </nav>
        <h1 class="font-serif text-white m-0" style="color: #ffffff !important; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            <i class="fas fa-truck-loading text-warning me-2"></i> Định Vị Khoảng Cách, Tính Cước Xe & Thanh Toán
        </h1>
    </div>
</div>

<div class="container my-5">
    <?php if (isset($error_msg)): ?>
        <div class="alert alert-danger rounded-3 mb-4"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <form id="checkoutOrderForm" onsubmit="handleOrderFormSubmit(event)">
        <input type="hidden" name="is_ajax" value="1">
        <input type="hidden" name="auction_id" value="<?= (int)($auction_id ?? 0) ?>">
        <!-- Input ẩn chứa cước xe và khoảng cách tính tự động từ bản đồ -->
        <input type="hidden" name="shipping_fee" id="inputShippingFee" value="470000">
        <input type="hidden" name="shipping_distance" id="inputShippingDistance" value="9.4">

        <div class="row g-4">
            <!-- CỘT THÔNG TIN NGƯỜI NHẬN & BẢN ĐỒ TÍNH KHOẢNG CÁCH -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #ffffff;">
                    <h4 class="font-serif text-dark mb-4"><i class="fas fa-address-card text-warning me-2"></i> Địa Chỉ Nhận Hàng & Bản Đồ Vận Chuyển</h4>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Họ và tên người nhận <span class="text-danger">*</span>:</label>
                        <input type="text" name="ten_nguoi_nhan" id="inputTenNguoiNhan" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name'] ?? 'Trịnh Trần Đăng Nhật') ?>" placeholder="Nhập họ và tên người nhận..." required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Số điện thoại liên hệ <span class="text-danger">*</span>:</label>
                            <input type="tel" name="dien_thoai_nhan" id="inputDienThoaiNhan" class="form-control" value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '0708362513') ?>" placeholder="Nhập số điện thoại người nhận..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Địa chỉ Email:</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email'] ?? 'dangnhattrinhtran@gmail.com') ?>" placeholder="Nhập địa chỉ email..." readonly>
                        </div>
                    </div>

                    <!-- Ô NHẬP ĐỊA CHỈ & TÌM KIẾM TRÊN BẢN ĐỒ (ENTER ĐỂ TÌM KIẾM) -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold d-flex justify-content-between align-items-center">
                            <span>Địa chỉ chi tiết nhận hàng <span class="text-danger">*</span>:</span>
                            <span class="badge bg-warning-subtle text-dark border border-warning small">
                                <i class="fas fa-keyboard text-primary me-1"></i> Gõ xong bấm Enter để tìm vị trí
                            </span>
                        </label>
                        <div class="input-group mb-2">
                            <input type="text" name="dia_chi_nhan" id="inputDiaChiNhan" class="form-control" value="<?= htmlspecialchars($_SESSION['user_address'] ?? 'Số 123 Đường Nguyễn Trãi, Quận 1, TP. Hồ Chí Minh') ?>" placeholder="Nhập số nhà, tên đường, phường/xã, quận/huyện... (Bấm Enter để định vị)" required onkeydown="if(event.key==='Enter'){ event.preventDefault(); searchAddressOnMap(); }">
                            <button type="button" class="btn btn-warning text-dark fw-bold px-3" onclick="searchAddressOnMap()">
                                <i class="fas fa-search-location me-1"></i> Tìm vị trí
                            </button>
                        </div>
                    </div>

                    <!-- NÚT CHỌN NHANH ĐỊA ĐIỂM TEST -->
                    <div class="mb-3">
                        <span class="small text-muted me-2 fw-bold"><i class="fas fa-map-pin text-danger"></i> Chọn nhanh khu vực:</span>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(10.7769, 106.7009, 'Quận 1, TP. Hồ Chí Minh')">📍 Quận 1 (9.4 km - 470k)</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(10.7788, 106.6322, 'Gần Tiệm Mộc, Q. Tân Phú, TP.HCM')">📍 Tân Phú (1.5 km - 75k)</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(10.8494, 106.7725, 'TP. Thủ Đức, TP. Hồ Chí Minh')">📍 Thủ Đức (18.5 km - 925k)</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(10.9804, 106.6519, 'Thủ Dầu Một, Bình Dương')">📍 Bình Dương (28 km - 1.4tr)</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(10.9574, 106.8427, 'TP. Biên Hòa, Đồng Nai')">📍 Đồng Nai (35 km - 1.75tr)</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2" style="font-size: 0.78rem;" onclick="selectPresetLocation(21.0285, 105.8542, 'Thủ đô Hà Nội')">📍 Hà Nội (1,720 km)</button>
                        </div>
                    </div>

                    <!-- BẢN ĐỒ TƯƠNG TÁC LEAFLET HIỂN THỊ KHO VÀ ĐIỂM GIAO -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-dark"><i class="fas fa-route me-1 text-danger"></i> Bản đồ tuyến đường vận chuyển xe tải:</span>
                            <span id="mapStatusText" class="small text-success fw-bold">✓ Đã định vị tuyến đường giao hàng</span>
                        </div>
                        <div id="orderMap" style="height: 290px; width: 100%; border-radius: 12px; border: 1.5px solid #ebdcd0; z-index: 1;"></div>
                    </div>

                    <!-- THẺ THÔNG TIN KHOẢNG CÁCH TỪ TIỆM ĐẾN CHỖ GIAO & CƯỚC PHÍ (CÔNG THỨC 50K/KM + 50Đ/M) -->
                    <div class="p-3 rounded-3 mb-4 shadow-sm" style="background: linear-gradient(135deg, #fdfaf5 0%, #f7f1e5 100%); border: 1.5px solid #dfb158;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger rounded-pill px-2 py-1"><i class="fas fa-road me-1"></i> Lộ trình xe</span>
                                <span class="small text-muted">Từ <strong>Showroom & Kho Tổng Tân Phú</strong> đến <strong>Điểm nhận hàng</strong></span>
                                <span class="badge bg-warning text-dark border border-warning" style="font-size: 0.75rem;"><i class="fas fa-tag me-1"></i> 50.000 đ/km (50 đ/m)</span>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success small" id="badgeDeliveryTime">Trong ngày (2 - 4 giờ)</span>
                        </div>

                        <div class="row g-3 mt-1 text-center text-sm-start">
                            <div class="col-sm-4 border-end">
                                <div class="small text-muted">Khoảng cách từ tiệm:</div>
                                <div class="fs-4 fw-bold text-danger font-monospace" id="routeDistanceText">9.4 km <span class="d-block text-muted" style="font-size: 0.72rem; font-weight: normal;">(~9.400 m)</span></div>
                                <div class="text-muted" style="font-size: 0.72rem;">Đường bộ thực tế</div>
                            </div>
                            <div class="col-sm-4 border-end">
                                <div class="small text-muted">Cước xe tải chuyên dụng:</div>
                                <div class="fs-4 fw-bold text-success font-monospace" id="routeFeeText">470.000 đ</div>
                                <div class="text-muted" style="font-size: 0.72rem;" id="routeFeeNote">50.000 đ/km (9.400 m × 50 đ/m)</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="small text-muted">Kho xuất phát:</div>
                                <div class="small fw-bold text-dark text-truncate" title="553/16/4 Lũy Bán Bích, P. Phú Thạnh, Q. Tân Phú, TP.HCM">553/16/4 Lũy Bán Bích</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Q. Tân Phú, TP. Hồ Chí Minh</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Ghi chú vận chuyển & Bốc xếp (Đặc thù đồ gỗ cồng kềnh):</label>
                        <textarea name="ghi_chu" id="inputGhiChu" rows="2" class="form-control" placeholder="Nhập ghi chú giao hàng (ví dụ: chuyển lên lầu, hẹn giờ nhận xe tải)..."></textarea>
                    </div>

                    <!-- PHẦN CHỌN MỨC ĐẶT CỌC TRƯỚC -->
                    <div class="p-3 rounded-4 mb-4" style="background: #fdfaf5; border: 1.5px solid #e2cbaf;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-hand-holding-usd text-warning fs-5 me-2"></i>
                            <h5 class="font-serif text-dark m-0">Lựa Chọn Mức Đặt Cọc Trước</h5>
                        </div>
                        <p class="small text-muted mb-3">
                            <i class="fas fa-shield-alt text-success me-1"></i> Đồ gỗ xưa & cổ vật giá trị cao được bọc lót chống xước và vận chuyển xe tải chuyên dụng. Quý khách có thể chọn <strong>đặt cọc trước từ 20%</strong> để giữ hiện vật, phần còn lại sẽ thanh toán khi xe giao tới nhà và quý khách kiểm tra mộc.
                        </p>

                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <label class="d-block w-100 h-100 cursor-pointer">
                                    <input type="radio" name="tile_coc" value="20" class="d-none deposit-radio" checked onchange="updateDepositSummary(20)">
                                    <div class="deposit-box p-3 text-center rounded-3 h-100 border active-deposit-box" id="box-20">
                                        <span class="badge bg-warning text-dark mb-1 small">Khuyên dùng</span>
                                        <div class="fw-bold fs-6 text-dark">Cọc 20%</div>
                                        <div class="text-danger fw-bold small mt-1" id="tile-card-20">0 đ</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="d-block w-100 h-100 cursor-pointer">
                                    <input type="radio" name="tile_coc" value="30" class="d-none deposit-radio" onchange="updateDepositSummary(30)">
                                    <div class="deposit-box p-3 text-center rounded-3 h-100 border" id="box-30">
                                        <span class="badge bg-secondary mb-1 small">Ưu tiên xe</span>
                                        <div class="fw-bold fs-6 text-dark">Cọc 30%</div>
                                        <div class="text-danger fw-bold small mt-1" id="tile-card-30">0 đ</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="d-block w-100 h-100 cursor-pointer">
                                    <input type="radio" name="tile_coc" value="50" class="d-none deposit-radio" onchange="updateDepositSummary(50)">
                                    <div class="deposit-box p-3 text-center rounded-3 h-100 border" id="box-50">
                                        <span class="badge bg-secondary mb-1 small">Nhanh chóng</span>
                                        <div class="fw-bold fs-6 text-dark">Cọc 50%</div>
                                        <div class="text-danger fw-bold small mt-1" id="tile-card-50">0 đ</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="d-block w-100 h-100 cursor-pointer">
                                    <input type="radio" name="tile_coc" value="100" class="d-none deposit-radio" onchange="updateDepositSummary(100)">
                                    <div class="deposit-box p-3 text-center rounded-3 h-100 border" id="box-100">
                                        <span class="badge bg-secondary mb-1 small">Toàn bộ</span>
                                        <div class="fw-bold fs-6 text-dark">100%</div>
                                        <div class="text-danger fw-bold small mt-1" id="tile-card-100">0 đ</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- PHƯƠNG THỨC THANH TOÁN (HỖ TRỢ VIETQR / PAYOS SANDBOX & MÃ NGÂN HÀNG 970422) -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="font-serif text-dark m-0"><i class="fas fa-money-check-alt text-warning me-2"></i> Phương Thức Thanh Toán</h5>
                        <span class="badge bg-success-subtle text-success border border-success small"><i class="fas fa-vial me-1"></i> Môi trường Giả lập Sandbox</span>
                    </div>
                    
                    <div class="form-check p-3 rounded-3 border mb-2" style="background: #faf7f2;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="phuong_thuc_tt" id="pay_vietqr" value="Chuyển khoản VietQR / PayOS" checked>
                        <label class="form-check-label fw-bold text-dark" for="pay_vietqr">
                            <span class="badge bg-primary text-white me-1">Tự động</span>
                            <span class="badge bg-warning text-dark me-1">Giả lập Sandbox</span>
                            <i class="fas fa-qrcode text-warning me-2"></i> Chuyển khoản VietQR / PayOS (Mã QR Thử Nghiệm)
                            <small class="d-block text-muted fw-normal mt-1">
                                <i class="fas fa-shield-alt text-success me-1"></i> Mã ngân hàng (BIN): <strong>970422</strong> (MB Bank) | STK Giả lập: <strong>9999-SANDBOX-TEST</strong> (An toàn, không trừ tiền thật).
                            </small>
                        </label>
                    </div>

                    <div class="form-check p-3 rounded-3 border mb-2" style="background: #faf7f2;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="phuong_thuc_tt" id="pay_bank" value="Chuyển khoản ngân hàng thường">
                        <label class="form-check-label fw-bold text-dark" for="pay_bank">
                            <i class="fas fa-university text-warning me-2"></i> Chuyển khoản ngân hàng (Ủy nhiệm chi thủ công)
                            <small class="d-block text-muted fw-normal mt-1">
                                Ngân hàng: <strong>MB Bank (Quân Đội)</strong> | Mã ngân hàng: <strong>970422</strong> | STK: <strong>9999-SANDBOX-TEST</strong> | Chủ TK: <strong>MỘC CỔ XƯA (SANDBOX)</strong>
                            </small>
                        </label>
                    </div>

                    <div class="form-check p-3 rounded-3 border mb-2" style="background: #faf7f2;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="phuong_thuc_tt" id="pay_showroom" value="Đặt cọc tại Showroom">
                        <label class="form-check-label fw-bold text-dark" for="pay_showroom">
                            <i class="fas fa-store text-warning me-2"></i> Thanh toán tiền cọc trực tiếp tại Showroom
                            <small class="d-block text-muted fw-normal mt-1">Quý khách ghé Showroom Mộc Cổ Xưa (553/16/4 Lũy Bán Bích, Tân Phú) để ngắm hiện vật và hoàn tất thủ tục cọc giữ hàng.</small>
                        </label>
                    </div>

                    <div class="form-check p-3 rounded-3 border" style="background: #faf7f2;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="phuong_thuc_tt" id="pay_cod" value="COD">
                        <label class="form-check-label fw-bold text-dark" for="pay_cod">
                            <i class="fas fa-hand-holding-usd text-warning me-2"></i> Thanh toán khi nhận hàng (COD toàn bộ)
                            <small class="d-block text-muted fw-normal mt-1">Nhân viên sẽ gọi điện xác thực thông tin đơn hàng trước khi xe tải xuất kho bàn giao.</small>
                        </label>
                    </div>
                </div>
            </div>

            <!-- CỘT TÓM TẮT ĐƠN HÀNG (CỘNG CƯỚC VẬN CHUYỂN TỰ ĐỘNG) -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 90px; background: #ffffff;">
                    <h4 class="font-serif text-dark mb-3"><i class="fas fa-box-open text-warning me-2"></i> Tóm Tắt Thanh Toán</h4>
                    
                    <div class="order-items-list mb-3" style="max-height: 240px; overflow-y: auto;">
                        <?php if (!empty($cart_items)): ?>
                            <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" class="rounded-2" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='Content/imagetourdien/default_avatar.jpg'">
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark small"><?= htmlspecialchars($item['ten_sanpham']) ?></h6>
                                            <small class="text-muted"><?= number_format($item['gia_ban'], 0, ',', '.') ?> đ x <?= $item['soluong'] ?></small>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-danger"><?= number_format($item['thanhtien'], 0, ',', '.') ?> đ</span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-3 text-muted small">
                                <i class="fas fa-shopping-cart me-1"></i> Chưa có món hàng trong giỏ.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tổng tiền hiện vật:</span>
                        <span class="fw-bold"><?= number_format($cart_total, 0, ',', '.') ?> đ</span>
                    </div>

                    <!-- DÒNG CƯỚC XE TẢI TÍNH TỰ ĐỘNG TỪ BẢN ĐỒ -->
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-2" style="background: #faf7f2;">
                        <div>
                            <span class="text-dark fw-bold small"><i class="fas fa-truck text-warning me-1"></i> Cước xe tải chuyên dụng:</span>
                            <div class="text-muted" style="font-size: 0.72rem;">Khoảng cách: <strong id="summaryDistanceText">9.4 km (~9.400 m)</strong></div>
                        </div>
                        <span class="fw-bold fs-6 text-danger" id="summaryShippingFeeText">470.000 đ</span>
                    </div>

                    <!-- TỔNG CỘNG ĐƠN HÀNG = TIỀN HÀNG + CƯỚC XE -->
                    <div class="d-flex justify-content-between align-items-center mb-2 pt-2 border-top">
                        <span class="fw-bold fs-6 text-dark">Tổng giá trị đơn hàng:</span>
                        <span class="fw-bold fs-5 text-dark" id="summaryFinalTotalText">0 đ</span>
                    </div>
                    <hr>

                    <!-- HỘP TÍNH TIỀN CỌC VÀ CÒN LẠI -->
                    <div class="p-3 rounded-3 mb-4" style="background: #faf7f2; border: 1.5px solid #ebd9c8;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark">Tiền cọc trước (<span id="txt-tile-coc">20%</span>):</span>
                            <span class="fw-bold fs-4 text-danger" id="txt-tien-coc">0 VNĐ</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="small text-muted">Còn lại khi nhận hàng & kiểm mộc:</span>
                            <span class="fw-bold text-dark fs-6" id="txt-con-lai">0 VNĐ</span>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitOrder" class="btn btn-warning w-100 fw-bold py-3 text-dark rounded-pill shadow-sm">
                        <i class="fas fa-check-circle me-2"></i> XÁC NHẬN ĐẶT CỌC & ĐẶT HÀNG
                    </button>
                    <a href="index.php?action=cart" class="btn btn-outline-secondary btn-sm w-100 rounded-pill mt-2">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại giỏ hàng
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ================= 1. MODAL THANH TOÁN VIETQR / PAYOS SANDBOX ================= -->
<div class="modal fade" id="vietQrModal" tabindex="-1" aria-labelledby="vietQrModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #ffffff;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%);">
                <div>
                    <h5 class="modal-title font-serif m-0 text-white" id="vietQrModalLabel">
                        <i class="fas fa-qrcode text-warning me-2"></i> Quét Mã Thanh Toán VietQR / PayOS
                    </h5>
                    <small class="text-warning-subtle" style="font-size: 0.78rem;">Môi trường thử nghiệm Giả Lập Sandbox (Không trừ tiền thật)</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <!-- CẢNH BÁO MÔI TRƯỜNG GIẢ LẬP SANDBOX -->
                <div class="alert alert-warning py-2 px-3 rounded-3 small mb-3 border-warning text-start">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="fas fa-shield-alt text-warning fs-5"></i>
                        <strong class="text-dark">CHẾ ĐỘ GIẢ LẬP SANDBOX - KHÔNG TRỪ TIỀN THẬT</strong>
                    </div>
                    <div class="text-muted" style="font-size: 0.76rem;">
                        Mã QR và thông tin tài khoản dưới đây được tạo nhằm mục đích demo đồ án. Quét mã này sẽ <strong>hoàn toàn không tính tiền thật</strong> trong tài khoản của quý khách.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <span class="badge bg-danger rounded-pill px-2 py-1 small"><i class="fas fa-vial me-1"></i> QR Giả Lập Test</span>
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill small fw-bold">
                        <i class="fas fa-clock me-1"></i> Hiệu lực: <span id="qrCountdown">09:59</span>
                    </span>
                </div>

                <!-- KHUNG MÃ QR GIẢ LẬP -->
                <div class="p-2 border rounded-3 d-inline-block shadow-sm mb-3 bg-white position-relative">
                    <img id="vietQrImg" src="" alt="Mã QR Giả Lập" style="width: 220px; height: 220px; object-fit: contain;">
                    <div class="position-absolute bottom-0 start-50 translate-middle-x bg-dark text-warning px-2 py-0 rounded-pill small" style="font-size: 0.68rem; opacity: 0.9; width: 90%;">
                        SANDBOX DEMO ONLY
                    </div>
                </div>

                <!-- THÔNG TIN NGÂN HÀNG & MÃ NGÂN HÀNG ĐẦY ĐỦ -->
                <div class="text-start p-3 rounded-3 mb-3 small" style="background: #faf7f2; border: 1.5px solid #ebdcd0;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Ngân hàng thụ hưởng:</span>
                        <strong class="text-dark">MB Bank (Quân Đội)</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Mã ngân hàng (Mã BIN VietQR):</span>
                        <strong class="text-danger font-monospace fs-6">970422 (MB)</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Số tài khoản giả lập:</span>
                        <strong class="text-primary font-monospace fs-6">9999-SANDBOX-TEST</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Tên chủ tài khoản:</span>
                        <strong class="text-dark">SHOWROOM MỘC CỔ XƯA (SANDBOX)</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Mã đơn hàng:</span>
                        <strong class="text-dark font-monospace" id="qrModalOrderCodeText">#DH001</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Số tiền cọc cần chuyển:</span>
                        <strong class="text-danger fs-6" id="qrModalAmountText">0 đ</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Nội dung chuyển khoản:</span>
                        <strong class="text-dark font-monospace" id="qrModalContentText">DATCOC</strong>
                    </div>
                </div>

                <!-- THANH MÔ PHỎNG TIẾN TRÌNH DUYỆT TỰ ĐỘNG TỪ WEBHOOK PAYOS -->
                <div class="p-2 rounded-3 mb-3 border text-start" style="background: #eef9f2; border-color: #badbcc !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold text-success" style="font-size: 0.78rem;">
                            <i class="fas fa-satellite-dish me-1"></i> Tín hiệu PayOS Sandbox:
                        </span>
                        <span class="badge bg-success text-white small" id="autoPayTimer" style="font-size: 0.72rem;">Đang kết nối...</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div id="autoPayProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>

                <button type="button" class="btn btn-success w-100 fw-bold py-2 rounded-pill shadow-sm mb-2" onclick="simulateSuccessfulPayment()">
                    <i class="fas fa-check-double me-1"></i> ⚡ XÁC NHẬN ĐÃ QUÉT MÃ & THANH TOÁN (GIẢ LẬP NGAY)
                </button>
                <button type="button" class="btn btn-outline-secondary w-100 rounded-pill btn-sm" data-bs-dismiss="modal">
                    Để sau / Đổi hình thức thanh toán khác
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= 2. MODAL THÀNH CÔNG TẠI CHỖ (GIAO DIỆN HÓA ĐƠN TRANG TRỌNG) ================= -->
<div class="modal fade" id="orderSuccessInPlaceModal" tabindex="-1" aria-labelledby="orderSuccessModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #ffffff;">
            <!-- Header Modal Sắc Nét Chuẩn Đồ Gỗ Quý -->
            <div class="p-4 text-center text-white position-relative" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); border-bottom: 4px solid #c99738;">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center shadow mb-2" style="width: 64px; height: 64px; background: #27ae60; color: #ffffff; font-size: 1.8rem;">
                    <i class="fas fa-check"></i>
                </div>
                <h4 class="font-serif text-white m-0 fw-bold">ĐẶT CỌC & ĐẶT HÀNG THÀNH CÔNG!</h4>
                <p class="text-light opacity-90 small m-0 mt-1">Đơn hàng của quý khách đã được ghi nhận trên hệ thống và chuyển giao cho bộ phận vận tải xe chuyên dụng.</p>
            </div>

            <div class="modal-body p-4 p-md-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: #faf7f2; border: 1px solid #ebdcd0;">
                            <h6 class="font-serif fw-bold text-dark border-bottom pb-2 mb-2">
                                <i class="fas fa-file-invoice text-warning me-1"></i> Thông Tin Hóa Đơn
                            </h6>
                            <div class="small mb-1">Mã đơn: <strong class="text-danger font-monospace fs-6" id="successOrderCode">#DH-00000</strong></div>
                            <div class="small mb-1">Ngày lập: <span id="successOrderDate">--/--/----</span></div>
                            <div class="small mb-1">Phương thức: <span class="badge bg-light text-dark border" id="successPaymentMethod">VietQR</span></div>
                            <div class="small">Trạng thái: <span class="badge bg-success">Đã xác nhận đặt cọc</span></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: #faf7f2; border: 1px solid #ebdcd0;">
                            <h6 class="font-serif fw-bold text-dark border-bottom pb-2 mb-2">
                                <i class="fas fa-truck-loading text-warning me-1"></i> Giao Nhận & Vận Chuyển
                            </h6>
                            <div class="small mb-1">Người nhận: <strong id="successRecipientName">---</strong></div>
                            <div class="small mb-1">Điện thoại: <span id="successRecipientPhone">---</span></div>
                            <div class="small mb-1">Khoảng cách xe: <strong class="text-danger" id="successDistanceText">---</strong></div>
                            <div class="small text-truncate" title="Địa chỉ giao">Địa chỉ: <span id="successRecipientAddress" class="text-muted">---</span></div>
                        </div>
                    </div>
                </div>

                <!-- BẢNG TÍNH TIỀN HÓA ĐƠN TRANG TRỌNG -->
                <div class="p-3 rounded-3 mb-3" style="background: #fdfbf7; border: 1.5px solid #dfb158;">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Tiền đồ gỗ nội thất:</span>
                        <strong class="fs-6 text-dark" id="successGoodsTotal">0 đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Cước xe tải chuyên dụng:</span>
                        <strong class="fs-6 text-danger" id="successShippingFee">0 đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 pt-2 border-top">
                        <span class="fw-bold text-dark">Tổng giá trị thanh toán:</span>
                        <strong class="fs-5 text-dark" id="successTotalAmount">0 đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Số tiền cọc đã ghi nhận (<span id="successDepositPercent">20%</span>):</span>
                        <strong class="fs-5 text-success" id="successDepositAmount">0 đ</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top">
                        <span class="fw-bold text-dark small">Số tiền còn lại khi nhận xe & kiểm mộc:</span>
                        <strong class="fs-5 text-danger" id="successRemainingAmount">0 đ</strong>
                    </div>
                </div>

                <!-- NÚT IN HÓA ĐƠN CHUẨN VÀ NÚT TIẾP TỤC -->
                <div class="d-flex flex-wrap gap-2 justify-content-center pt-2">
                    <button type="button" class="btn btn-dark rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="printOrderInvoice()">
                        <i class="fas fa-print text-warning me-2"></i> In Hóa Đơn / Phiếu Giao Xe (Chuẩn A4)
                    </button>
                    <a href="index.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                        <i class="fas fa-shopping-bag me-1"></i> Tiếp Tục Mua Sắm
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= 3. MẪU HÓA ĐƠN BÁN HÀNG & PHIẾU ĐẶT CỌC GIAO XE (CHUYÊN DÙNG ĐỂ IN A4) ================= -->
<div id="printableInvoiceArea" class="d-none">
    <!-- Header Thông Tin Showroom -->
    <table style="width: 100%; border-collapse: collapse; border: none; margin-bottom: 12px;">
        <tr style="border: none;">
            <td style="border: none; width: 68%; vertical-align: top; padding: 0;">
                <div style="font-size: 15pt; font-weight: bold; text-transform: uppercase; color: #2b170c; font-family: 'Times New Roman', serif;">
                    SHOWROOM & XƯỞNG MỘC CỔ XƯA
                </div>
                <div style="font-size: 10pt; color: #222; margin-top: 3px;">
                    <strong>Địa chỉ:</strong> 553/16/4 Đ. Lũy Bán Bích, P. Phú Thạnh, Q. Tân Phú, TP. Hồ Chí Minh
                </div>
                <div style="font-size: 10pt; color: #222;">
                    <strong>Hotline / Zalo:</strong> 0708.362.513 - 0987.654.321 | <strong>Website:</strong> banvadaugiadogocu.test
                </div>
                <div style="font-size: 9.5pt; color: #555; font-style: italic;">
                    Chuyên: Đồ gỗ lối cổ, trường kỷ, sập gụ tủ chè, đồng hồ ODO, tượng gỗ quý nguyên khối
                </div>
            </td>
            <td style="border: none; width: 32%; text-align: right; vertical-align: top; padding: 0;">
                <div style="font-size: 9.5pt; color: #333;">Mẫu số: <strong>01GTKT-3LL</strong></div>
                <div style="font-size: 9.5pt; color: #333;">Ký hiệu: <strong>MCX/26P</strong></div>
                <div style="font-size: 12pt; font-weight: bold; color: #c0392b; margin-top: 4px;" id="printOrderCode">
                    Số: #DH-00000
                </div>
                <div style="font-size: 9pt; color: #555;" id="printOrderDate">
                    Ngày: --/--/----
                </div>
            </td>
        </tr>
    </table>
    <div style="height: 2px; background: #2b170c; margin-bottom: 14px;"></div>

    <!-- Tiêu Đề Hóa Đơn -->
    <div style="text-align: center; margin-bottom: 16px;">
        <h2 style="font-size: 18pt; font-weight: bold; text-transform: uppercase; margin: 0; color: #2b170c; font-family: 'Times New Roman', serif; letter-spacing: 0.5px;">
            HÓA ĐƠN BÁN HÀNG & PHIẾU ĐẶT CỌC GIAO XE
        </h2>
        <div style="font-size: 10pt; font-style: italic; color: #555; margin-top: 3px;">
            (Vận chuyển xe tải chuyên dụng bọc lót chống trầy xước & Kiểm mộc thu tiền tại nhà)
        </div>
    </div>

    <!-- Khung Thông Tin Khách Hàng -->
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #000; margin-bottom: 14px; font-size: 10pt;">
        <tr>
            <td style="border: 1px solid #000; padding: 6px 10px; width: 60%;">
                <strong>Họ và tên người nhận:</strong> <span id="printRecipientName" style="font-weight: bold; text-transform: uppercase;">---</span>
            </td>
            <td style="border: 1px solid #000; padding: 6px 10px; width: 40%;">
                <strong>Số điện thoại:</strong> <span id="printRecipientPhone" style="font-weight: bold;">---</span>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border: 1px solid #000; padding: 6px 10px;">
                <strong>Địa chỉ giao nhận hàng:</strong> <span id="printRecipientAddress">---</span>
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 6px 10px;">
                <strong>Lộ trình vận chuyển:</strong> Từ Showroom Tân Phú đến nơi nhận (<strong id="printDistanceText" style="color: #c0392b;">---</strong>)
            </td>
            <td style="border: 1px solid #000; padding: 6px 10px;">
                <strong>Phương thức:</strong> <span id="printPaymentMethod">Chuyển khoản VietQR / PayOS</span>
            </td>
        </tr>
    </table>

    <!-- Bảng Kê Chi Tiết Sản Phẩm -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10pt;">
        <thead>
            <tr style="background-color: #f2ede4; text-align: center; font-weight: bold;">
                <th style="border: 1px solid #000; padding: 6px 4px; width: 35px;">STT</th>
                <th style="border: 1px solid #000; padding: 6px 8px; text-align: left;">Tên Hiện Vật / Tác Phẩm Gỗ Quý</th>
                <th style="border: 1px solid #000; padding: 6px 4px; width: 65px;">ĐVT</th>
                <th style="border: 1px solid #000; padding: 6px 4px; width: 55px;">SL</th>
                <th style="border: 1px solid #000; padding: 6px 8px; width: 125px; text-align: right;">Đơn giá (VNĐ)</th>
                <th style="border: 1px solid #000; padding: 6px 8px; width: 140px; text-align: right;">Thành tiền (VNĐ)</th>
            </tr>
        </thead>
        <tbody id="printItemsTableBody">
            <!-- Tự động kết xuất danh sách món hàng -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="border: 1px solid #000; padding: 5px 8px; text-align: right; font-weight: bold;">Cộng tiền đồ gỗ:</td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right; font-weight: bold;" id="printGoodsTotal">0 đ</td>
            </tr>
            <tr>
                <td colspan="5" style="border: 1px solid #000; padding: 5px 8px; text-align: right;">Cước xe tải chuyên dụng (Theo khoảng cách):</td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right; color: #c0392b; font-weight: bold;" id="printShippingFee">0 đ</td>
            </tr>
            <tr style="background-color: #faf5ed; font-weight: bold;">
                <td colspan="5" style="border: 1px solid #000; padding: 6px 8px; text-align: right; text-transform: uppercase;">TỔNG GIÁ TRỊ ĐƠN HÀNG:</td>
                <td style="border: 1px solid #000; padding: 6px 8px; text-align: right; font-size: 11pt; color: #2b170c;" id="printTotalAmount">0 đ</td>
            </tr>
            <tr style="color: #1b4d3e; font-weight: bold;">
                <td colspan="5" style="border: 1px solid #000; padding: 5px 8px; text-align: right;">
                    ✓ Số tiền đặt cọc đã ghi nhận (<span id="printDepositPercent">20%</span>):
                </td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right; font-size: 11pt;" id="printDepositAmount">0 đ</td>
            </tr>
            <tr style="background-color: #fdf2f2; color: #c0392b; font-weight: bold;">
                <td colspan="5" style="border: 2px solid #000; padding: 6px 8px; text-align: right; text-transform: uppercase;">
                    SỐ TIỀN CÒN LẠI THU KHI GIAO XE & KIỂM MỘC:
                </td>
                <td style="border: 2px solid #000; padding: 6px 8px; text-align: right; font-size: 11.5pt;" id="printRemainingAmount">0 đ</td>
            </tr>
        </tfoot>
    </table>

    <!-- Số Tiền Bằng Chữ & Cam Kết -->
    <div style="font-size: 9.5pt; margin-bottom: 16px; line-height: 1.5; font-style: italic;">
        <div>- Tiền đặt cọc bằng chữ: <strong id="printDepositWords">---</strong></div>
        <div>- Tiền còn lại phải thu bằng chữ: <strong id="printRemainingWords" style="color: #c0392b;">---</strong></div>
        <div style="margin-top: 3px; color: #444;">
            * <strong>Cam kết chất lượng:</strong> 100% gỗ tự nhiên đúng niên đại mộc xưa, bọc lót nẹp góc chống va đập. Quý khách vui lòng kiểm tra kỹ hiện vật trước khi thanh toán phần tiền còn lại cho tài xế xe tải.
        </div>
    </div>

    <!-- Chữ Ký 4 Bên Chuẩn Hóa Đơn -->
    <table style="width: 100%; border-collapse: collapse; border: none; text-align: center; margin-top: 20px;">
        <tr style="border: none;">
            <td style="border: none; width: 25%; vertical-align: top;">
                <strong style="font-size: 10pt;">Người Mua Hàng</strong><br>
                <span style="font-size: 8.5pt; color: #555; font-style: italic;">(Ký & ghi rõ họ tên)</span>
                <div style="height: 55px;"></div>
                <div id="printSignCustomer" style="font-weight: bold; font-size: 10pt; text-transform: uppercase;">---</div>
            </td>
            <td style="border: none; width: 25%; vertical-align: top;">
                <strong style="font-size: 10pt;">Tài Xế Giao Xe</strong><br>
                <span style="font-size: 8.5pt; color: #555; font-style: italic;">(Ký & ghi rõ họ tên)</span>
                <div style="height: 55px;"></div>
                <div style="font-weight: bold; font-size: 10pt;">Tài xế Mộc Cổ Xưa</div>
            </td>
            <td style="border: none; width: 25%; vertical-align: top;">
                <strong style="font-size: 10pt;">Thủ Kho Xuất Xưởng</strong><br>
                <span style="font-size: 8.5pt; color: #555; font-style: italic;">(Ký & ghi rõ họ tên)</span>
                <div style="height: 55px;"></div>
                <div style="font-weight: bold; font-size: 10pt;">Trần Văn Mộc</div>
            </td>
            <td style="border: none; width: 25%; vertical-align: top;">
                <strong style="font-size: 10pt;">Đại Diện Showroom</strong><br>
                <span style="font-size: 8.5pt; color: #555; font-style: italic;">(Ký, đóng dấu)</span>
                <div style="height: 55px;"></div>
                <div style="font-weight: bold; font-size: 10pt; color: #c0392b;">MỘC CỔ XƯA</div>
            </td>
        </tr>
    </table>
</div>

<style>
.cursor-pointer { cursor: pointer; }
.deposit-box {
    transition: all 0.25s ease;
    background: #ffffff;
}
.deposit-box:hover {
    border-color: #d4af37 !important;
    background: #fffdf5;
}
.active-deposit-box {
    border: 2px solid #b8860b !important;
    background: #fffdf5 !important;
    box-shadow: 0 4px 12px rgba(184, 134, 11, 0.15);
}
.custom-warehouse-pin, .custom-dest-pin {
    background: none;
    border: none;
}

/* CSS DÀNH RIÊNG CHO IN ẤN HÓA ĐƠN CHUẨN A4 */
@media print {
    /* 1. Ẩn toàn bộ giao diện website, navbar, header, footer, bản đồ, backdrop modal */
    html, body {
        background: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    body * {
        visibility: hidden !important;
    }
    nav, header, footer, .breadcrumb, form, #orderMap, .modal, .modal-backdrop, .btn, .py-4, .sticky-top {
        display: none !important;
    }

    /* 2. Chỉ hiện thị duy nhất vùng Hóa đơn in #printableInvoiceArea */
    #printableInvoiceArea, #printableInvoiceArea * {
        visibility: visible !important;
    }
    #printableInvoiceArea {
        display: block !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 4mm 8mm !important;
        background: #ffffff !important;
        color: #000000 !important;
        box-shadow: none !important;
        border: none !important;
        font-family: "Times New Roman", Times, serif !important;
        line-height: 1.4 !important;
    }
    @page {
        size: A4 portrait;
        margin: 8mm 10mm;
    }
}
</style>

<script>
// ================= CẤU HÌNH KHO & BIẾN TỔNG QUAN =================
const WAREHOUSE_COORDS = { lat: 10.7788, lng: 106.6322 }; // 553/16/4 Lũy Bán Bích, P. Phú Thạnh, Q. Tân Phú, TP.HCM
const WAREHOUSE_NAME = 'Showroom & Kho Tổng Mộc Cổ Xưa';
const WAREHOUSE_ADDRESS = '553/16/4 Đ. Lũy Bán Bích, P. Phú Thạnh, Q. Tân Phú, TP. Hồ Chí Minh';

const cartTotalVal = <?= (float)$cart_total ?>;
let currentDistanceKm = 9.4;
let currentShippingFee = 470000;
let currentFinalTotal = cartTotalVal + currentShippingFee;
let currentDepositPercent = 20;
let currentDepositAmount = Math.round(currentFinalTotal * 0.2);
let currentRemainingAmount = currentFinalTotal - currentDepositAmount;
let pendingOrderData = null;

// ================= 1. HÀM TÍNH KHOẢNG CÁCH HAVERSINE & CƯỚC XE TẢI (50K/KM + 50Đ/M) =================
function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
    const R = 6371; // Bán kính Trái Đất (km)
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    const straightDistance = R * c;
    const roadDistance = straightDistance * 1.25; // Hệ số đường bộ quanh co ~ 1.25x
    return Math.round(roadDistance * 10) / 10;
}

function calculateFurnitureShippingFee(distanceKm) {
    // Quy đổi khoảng cách sang mét: 1 km = 1.000 mét
    const meters = Math.round(distanceKm * 1000);

    // Cứ 1 km là 50.000 đ => Mỗi 1 mét là 50 đ (50.000 / 1.000)
    let fee = meters * 50;

    // Làm tròn đến hàng nghìn đồng để số tiền chẵn, tiện chuyển khoản VietQR
    fee = Math.round(fee / 1000) * 1000;
    if (fee < 10000 && distanceKm > 0) {
        fee = 10000; // Cước tối thiểu cho chuyến xe
    }

    let timeText = 'Trong ngày (2 - 4 giờ)';
    if (distanceKm <= 5) {
        timeText = 'Hỏa tốc trong ngày (1 - 2 giờ)';
    } else if (distanceKm <= 20) {
        timeText = 'Giao trong ngày (2 - 4 giờ)';
    } else if (distanceKm <= 50) {
        timeText = 'Giao xe tải trong ngày (3 - 6 giờ)';
    } else if (distanceKm <= 300) {
        timeText = 'Giao xe tải liên tỉnh (1 - 2 ngày)';
    } else {
        timeText = 'Giao toàn quốc (3 - 5 ngày)';
    }

    const note = `50.000 đ/km (${meters.toLocaleString('vi-VN')} m × 50 đ/m)`;
    return { fee, timeText, note, meters };
}

// Cập nhật toàn bộ bảng giá và tiền cọc khi cước xe hoặc khoảng cách thay đổi
function updateShippingAndTotals(distanceKm) {
    currentDistanceKm = distanceKm;
    const calc = calculateFurnitureShippingFee(distanceKm);
    currentShippingFee = calc.fee;
    currentFinalTotal = cartTotalVal + currentShippingFee;

    // Cập nhật input ẩn gửi form
    document.getElementById('inputShippingDistance').value = currentDistanceKm;
    document.getElementById('inputShippingFee').value = currentShippingFee;

    // Cập nhật Thẻ hiển thị dưới bản đồ (hiển thị cả km và số mét chính xác)
    const metersFormatted = calc.meters.toLocaleString('vi-VN');
    document.getElementById('routeDistanceText').innerHTML = `${currentDistanceKm} km <span class="d-block text-muted" style="font-size: 0.72rem; font-weight: normal;">(~${metersFormatted} m)</span>`;
    document.getElementById('routeFeeText').textContent = new Intl.NumberFormat('vi-VN').format(currentShippingFee) + ' đ';
    document.getElementById('badgeDeliveryTime').textContent = calc.timeText;
    document.getElementById('routeFeeNote').textContent = calc.note;

    // Cập nhật Bảng tóm tắt bên phải
    document.getElementById('summaryDistanceText').textContent = `${currentDistanceKm} km (~${metersFormatted} m)`;
    document.getElementById('summaryShippingFeeText').textContent = new Intl.NumberFormat('vi-VN').format(currentShippingFee) + ' đ';
    document.getElementById('summaryFinalTotalText').textContent = new Intl.NumberFormat('vi-VN').format(currentFinalTotal) + ' đ';

    // Tính lại mức tiền cọc trên tổng cuối cùng
    recalculateDeposit();
}

function recalculateDeposit() {
    if (currentDepositPercent === 100) {
        currentDepositAmount = currentFinalTotal;
    } else {
        currentDepositAmount = Math.round(currentFinalTotal * currentDepositPercent / 100);
    }
    currentRemainingAmount = Math.max(0, currentFinalTotal - currentDepositAmount);

    document.getElementById('txt-tile-coc').textContent = currentDepositPercent + '%';
    document.getElementById('txt-tien-coc').textContent = new Intl.NumberFormat('vi-VN').format(currentDepositAmount) + ' VNĐ';
    document.getElementById('txt-con-lai').textContent = new Intl.NumberFormat('vi-VN').format(currentRemainingAmount) + ' VNĐ';

    // Cập nhật số tiền trên các ô radio đặt cọc
    [20, 30, 50, 100].forEach(p => {
        const amt = (p === 100) ? currentFinalTotal : Math.round(currentFinalTotal * p / 100);
        const cardEl = document.getElementById('tile-card-' + p);
        if (cardEl) {
            cardEl.textContent = new Intl.NumberFormat('vi-VN').format(amt) + ' đ';
        }
    });
}

function updateDepositSummary(percent) {
    currentDepositPercent = percent;
    ['20', '30', '50', '100'].forEach(p => {
        const box = document.getElementById('box-' + p);
        if (box) {
            if (p == percent) {
                box.classList.add('active-deposit-box');
            } else {
                box.classList.remove('active-deposit-box');
            }
        }
    });
    recalculateDeposit();
}

// ================= 2. BẢN ĐỒ LEAFLET HAI ĐIỂM (TIỆM & ĐÍCH) =================
let orderMap = null;
let warehouseMarker = null;
let destMarker = null;
let routeLine = null;

function createWarehousePin() {
    return L.divIcon({
        className: 'custom-warehouse-pin',
        html: `
            <div style="background: linear-gradient(135deg, #2b170c 0%, #7b4b35 100%); color: #dfb158; width: 42px; height: 42px; border-radius: 50% 50% 50% 4px; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0,0,0,0.4); border: 2px solid #dfb158;">
                <div style="transform: rotate(45deg); font-size: 18px;">🏛️</div>
            </div>
        `,
        iconSize: [42, 42],
        iconAnchor: [21, 42],
        popupAnchor: [0, -42]
    });
}

function createDestPin() {
    return L.divIcon({
        className: 'custom-dest-pin',
        html: `
            <div style="background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%); color: #ffffff; width: 42px; height: 42px; border-radius: 50% 50% 50% 4px; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(192,57,43,0.5); border: 2.5px solid #ffffff;">
                <div style="transform: rotate(45deg); font-size: 18px;">🚚</div>
            </div>
        `,
        iconSize: [42, 42],
        iconAnchor: [21, 42],
        popupAnchor: [0, -42]
    });
}

function initOrderMap() {
    const mapEl = document.getElementById('orderMap');
    if (!mapEl) return;

    const defaultDestLat = 10.7769; // Quận 1
    const defaultDestLng = 106.7009;

    orderMap = L.map('orderMap', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap &copy; Mộc Cổ Xưa'
    }).addTo(orderMap);

    // 1. Ghim Tiệm Mộc / Kho Tân Phú (Cố định xuất phát)
    warehouseMarker = L.marker([WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng], {
        icon: createWarehousePin()
    }).addTo(orderMap);

    warehouseMarker.bindPopup(`
        <div style="font-size: 13px; min-width: 200px;">
            <strong style="color: #7b4b35; font-size: 14px;">🏛️ ${WAREHOUSE_NAME}</strong><br/>
            <div style="margin-top: 4px; color: #555;">${WAREHOUSE_ADDRESS}</div>
            <div style="margin-top: 6px; font-weight: bold; color: #c99738;">Xuất phát điểm xe tải chuyên dụng</div>
        </div>
    `);

    // 2. Ghim Điểm Nhận Hàng của Khách (Có thể kéo thả)
    destMarker = L.marker([defaultDestLat, defaultDestLng], {
        icon: createDestPin(),
        draggable: true
    }).addTo(orderMap);

    destMarker.bindPopup(`
        <div style="font-size: 13px; min-width: 180px;">
            <strong style="color: #c0392b; font-size: 14px;">🚚 Điểm Nhận Hàng</strong><br/>
            <div style="margin-top: 4px; color: #666;">Kéo ghim hoặc click trên bản đồ để đổi địa chỉ.</div>
        </div>
    `);

    // 3. Đường nối tuyến đường màu vàng kim đứt đoạn
    routeLine = L.polyline([
        [WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng],
        [defaultDestLat, defaultDestLng]
    ], {
        color: '#c99738',
        weight: 4,
        dashArray: '8, 8',
        opacity: 0.95
    }).addTo(orderMap);

    orderMap.fitBounds(routeLine.getBounds(), { padding: [40, 40] });

    // Sự kiện kéo thả marker điểm giao
    destMarker.on('dragend', function(e) {
        const pos = destMarker.getLatLng();
        handleDestinationChanged(pos.lat, pos.lng, true);
    });

    // Sự kiện click bản đồ để di chuyển điểm giao
    orderMap.on('click', function(e) {
        handleDestinationChanged(e.latlng.lat, e.latlng.lng, true);
    });

    // Tính toán ban đầu cho Quận 1
    const initialDistance = calculateHaversineDistance(WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng, defaultDestLat, defaultDestLng);
    updateShippingAndTotals(initialDistance);

    // Nếu đã có địa chỉ sẵn trong ô nhập -> thử tìm kiếm
    const initAddress = document.getElementById('inputDiaChiNhan').value.trim();
    if (initAddress && !initAddress.includes('Quận 1')) {
        geocodeAddress(initAddress);
    }
}

function handleDestinationChanged(lat, lng, doReverseGeocode = true) {
    if (destMarker) {
        destMarker.setLatLng([lat, lng]);
    }
    if (routeLine) {
        routeLine.setLatLngs([
            [WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng],
            [lat, lng]
        ]);
        orderMap.fitBounds(routeLine.getBounds(), { padding: [40, 40] });
    }

    // Tính khoảng cách km từ Tiệm Mộc
    const distanceKm = calculateHaversineDistance(WAREHOUSE_COORDS.lat, WAREHOUSE_COORDS.lng, lat, lng);
    updateShippingAndTotals(distanceKm);

    if (doReverseGeocode) {
        document.getElementById('mapStatusText').textContent = 'Đang tra cứu tên địa chỉ...';
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
            headers: { 'Accept-Language': 'vi' }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                document.getElementById('inputDiaChiNhan').value = data.display_name;
                document.getElementById('mapStatusText').textContent = `✓ Đã cập nhật (${distanceKm} km từ tiệm)`;
                destMarker.bindPopup(`
                    <div style="font-size: 13px; min-width: 200px;">
                        <strong style="color: #c0392b;">🚚 Điểm Nhận Hàng (${distanceKm} km)</strong><br/>
                        <div style="margin-top: 4px; color: #333;">${data.display_name}</div>
                        <div style="margin-top: 4px; color: #27ae60; font-weight: bold;">Cước xe: ${document.getElementById('routeFeeText').textContent}</div>
                    </div>
                `).openPopup();
            }
        })
        .catch(err => {
            console.error('Lỗi reverse geocode:', err);
            document.getElementById('mapStatusText').textContent = `✓ Đã chọn điểm (${distanceKm} km từ tiệm)`;
        });
    }
}

function searchAddressOnMap() {
    const address = document.getElementById('inputDiaChiNhan').value.trim();
    if (!address) {
        alert('Vui lòng nhập địa chỉ cần tìm kiếm!');
        return;
    }
    geocodeAddress(address);
}

function geocodeAddress(address) {
    document.getElementById('mapStatusText').textContent = 'Đang tìm kiếm vị trí...';
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&countrycodes=vn&limit=1`, {
        headers: { 'Accept-Language': 'vi' }
    })
    .then(res => res.json())
    .then(results => {
        if (results && results.length > 0) {
            const lat = parseFloat(results[0].lat);
            const lon = parseFloat(results[0].lon);
            handleDestinationChanged(lat, lon, false);
            destMarker.bindPopup(`
                <div style="font-size: 13px; min-width: 200px;">
                    <strong style="color: #c0392b;">🚚 ${results[0].display_name}</strong><br/>
                    <div style="color: #7b4b35; margin-top: 4px;">Khoảng cách: <strong>${currentDistanceKm} km</strong></div>
                    <div style="color: #27ae60; font-weight: bold;">Cước xe: ${document.getElementById('routeFeeText').textContent}</div>
                </div>
            `).openPopup();
            document.getElementById('mapStatusText').textContent = `✓ Đã tìm thấy vị trí (${currentDistanceKm} km từ tiệm)`;
        } else {
            document.getElementById('mapStatusText').textContent = 'Không tìm thấy tọa độ, giữ nguyên khoảng cách hiện tại';
        }
    })
    .catch(err => {
        console.error('Lỗi geocode:', err);
        document.getElementById('mapStatusText').textContent = 'Lỗi tìm kiếm bản đồ';
    });
}

function selectPresetLocation(lat, lng, label) {
    document.getElementById('inputDiaChiNhan').value = label;
    handleDestinationChanged(lat, lng, false);
    destMarker.bindPopup(`
        <div style="font-size: 13px; min-width: 180px;">
            <strong style="color: #c0392b;">🚚 ${label}</strong><br/>
            <div style="color: #7b4b35; margin-top: 4px;">Khoảng cách: <strong>${currentDistanceKm} km</strong></div>
            <div style="color: #27ae60; font-weight: bold;">Cước xe: ${document.getElementById('routeFeeText').textContent}</div>
        </div>
    `).openPopup();
}

// ================= 3. XỬ LÝ GỬI FORM ĐẶT HÀNG & MODAL TẠI CHỖ =================
function handleOrderFormSubmit(e) {
    e.preventDefault();

    const form = document.getElementById('checkoutOrderForm');
    const formData = new FormData(form);
    const method = formData.get('phuong_thuc_tt');

    const btnSubmit = document.getElementById('btnSubmitOrder');
    btnSubmit.disabled = true;
    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Đang xử lý tạo đơn...';

    // Gửi AJAX tạo đơn hàng vào Controller hoadon.php
    fetch('index.php?action=hoadon&act=ajax_submit_order', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(async res => {
        const text = await res.text();
        try {
            return JSON.parse(text);
        } catch (err) {
            console.error('Lỗi phân tích cú pháp JSON máy chủ trả về:', text);
            throw new Error('Máy chủ phản hồi: ' + text.substring(0, 150));
        }
    })
    .then(data => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = '<i class="fas fa-check-circle me-2"></i> XÁC NHẬN ĐẶT CỌC & ĐẶT HÀNG';

        if (!data.success) {
            alert(data.message || 'Lỗi khi đặt hàng!');
            return;
        }

        pendingOrderData = data;

        // Nếu là phương thức VietQR -> Mở Modal quét mã QR giả lập Sandbox
        if (method === 'Chuyển khoản VietQR / PayOS') {
            openVietQrModal(data);
        } else {
            // Mở thẳng popup thông báo thành công tại chỗ (COD, chuyển khoản thường, showroom)
            showOrderSuccessModal(data);
        }
    })
    .catch(err => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = '<i class="fas fa-check-circle me-2"></i> XÁC NHẬN ĐẶT CỌC & ĐẶT HÀNG';
        console.error('Lỗi AJAX đơn hàng:', err);
        alert(err.message || 'Có lỗi xảy ra khi tạo đơn hàng, vui lòng thử lại!');
    });
}

// ================= 4. MODAL VIETQR GIẢ LẬP SANDBOX & ĐẾM NGƯỢC =================
let countdownInterval = null;
let autoPayInterval = null;

function openVietQrModal(orderData) {
    const deposit = orderData.tien_coc || currentDepositAmount;
    const orderCode = orderData.order_code || 'DH001';
    const memo = `DATCOC ${orderCode}`;

    const orderCodeEl = document.getElementById('qrModalOrderCodeText');
    if (orderCodeEl) orderCodeEl.textContent = '#' + orderCode;
    document.getElementById('qrModalAmountText').textContent = new Intl.NumberFormat('vi-VN').format(deposit) + ' VNĐ';
    document.getElementById('qrModalContentText').textContent = memo;

    // TẠO MÃ QR GIẢ LẬP SANDBOX (KHÔNG TRỪ TIỀN THẬT TỪ NGÂN HÀNG)
    const qrData = `[GIẢ LẬP SANDBOX - KHÔNG TRỪ TIỀN THẬT]\nĐơn hàng: ${orderCode}\nSố tiền cọc: ${deposit.toLocaleString('vi-VN')} VNĐ\nNgân hàng: MB Bank (Mã BIN: 970422)\nSTK Giả Lập: 9999-SANDBOX-TEST\nChủ TK: SHOWROOM MỘC CỔ XƯA (SANDBOX)`;
    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(qrData)}&margin=10`;
    document.getElementById('vietQrImg').src = qrUrl;

    let secondsLeft = 600;
    const countdownEl = document.getElementById('qrCountdown');
    if (countdownInterval) clearInterval(countdownInterval);

    countdownInterval = setInterval(() => {
        secondsLeft--;
        if (secondsLeft <= 0) {
            clearInterval(countdownInterval);
            countdownEl.textContent = 'Hết hạn';
        } else {
            const m = Math.floor(secondsLeft / 60);
            const s = secondsLeft % 60;
            countdownEl.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        }
    }, 1000);

    // MÔ PHỎNG TIẾN TRÌNH WEBHOOK PAYOS (TỰ ĐỘNG XÁC NHẬN SAU 5 GIÂY)
    const pBar = document.getElementById('autoPayProgressBar');
    const timerText = document.getElementById('autoPayTimer');
    if (pBar) pBar.style.width = '0%';
    if (autoPayInterval) clearInterval(autoPayInterval);

    const startTime = Date.now();
    const duration = 5000; // 5 giây đếm ngược mô phỏng

    autoPayInterval = setInterval(() => {
        const elapsed = Date.now() - startTime;
        const pct = Math.min(100, Math.round((elapsed / duration) * 100));
        if (pBar) pBar.style.width = pct + '%';
        const secondsRemaining = Math.max(0, Math.ceil((duration - elapsed) / 1000));
        if (timerText) {
            timerText.textContent = `Tự động duyệt sau ${secondsRemaining}s...`;
        }

        if (elapsed >= duration) {
            clearInterval(autoPayInterval);
            simulateSuccessfulPayment();
        }
    }, 100);

    const modal = new bootstrap.Modal(document.getElementById('vietQrModal'));
    modal.show();
}

function simulateSuccessfulPayment() {
    if (autoPayInterval) clearInterval(autoPayInterval);
    if (countdownInterval) clearInterval(countdownInterval);

    const vietQrModalEl = document.getElementById('vietQrModal');
    const modalInstance = bootstrap.Modal.getInstance(vietQrModalEl);
    if (modalInstance) {
        modalInstance.hide();
    }

    if (pendingOrderData) {
        showOrderSuccessModal(pendingOrderData);
    }
}

// ================= 5. HÀM ĐỌC SỐ TIỀN THÀNH CHỮ & IN HÓA ĐƠN CHUẨN A4 =================
function convertNumberToVietnameseWords(num) {
    if (!num || num === 0) return 'Không đồng chẵn.';
    const ChuSo = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    const Tien = ['', ' nghìn', ' triệu', ' tỷ', ' nghìn tỷ', ' triệu tỷ'];

    function docBlock(so, dayDu) {
        let tram = Math.floor(so / 100);
        let chuc = Math.floor((so % 100) / 10);
        let donvi = so % 10;
        let ketQua = '';
        if (dayDu || tram > 0) {
            ketQua += ' ' + ChuSo[tram] + ' trăm';
            ketQua += docChuc(chuc, donvi);
        } else {
            ketQua += docChuc(chuc, donvi);
        }
        return ketQua;
    }

    function docChuc(chuc, donvi) {
        let kq = '';
        if (chuc > 1) {
            kq += ' ' + ChuSo[chuc] + ' mươi';
            if (donvi === 1) kq += ' mốt';
            else if (donvi === 5) kq += ' lăm';
            else if (donvi > 0) kq += ' ' + ChuSo[donvi];
        } else if (chuc === 1) {
            kq += ' mười';
            if (donvi === 1) kq += ' một';
            else if (donvi === 5) kq += ' lăm';
            else if (donvi > 0) kq += ' ' + ChuSo[donvi];
        } else {
            if (donvi > 0) {
                kq += ' lẻ ' + ChuSo[donvi];
            }
        }
        return kq;
    }

    let strSo = Math.round(num).toString();
    let i = strSo.length;
    let viTri = 0;
    let ketQua = '';

    while (i > 0) {
        let block = parseInt(strSo.substring(Math.max(0, i - 3), i), 10);
        if (block > 0) {
            let chu = docBlock(block, i > 3);
            ketQua = chu + Tien[viTri] + ketQua;
        }
        viTri++;
        i -= 3;
    }

    ketQua = ketQua.trim();
    if (!ketQua) return 'Không đồng chẵn.';
    return ketQua.charAt(0).toUpperCase() + ketQua.slice(1) + ' đồng chẵn.';
}

function preparePrintableInvoice(data) {
    const d = data || pendingOrderData || {};
    const orderCode = d.order_code || ('DH-' + (d.id_hoadon || '00001'));
    const orderDate = d.ngay_dat || new Date().toLocaleString('vi-VN');
    const recipientName = d.ten_nguoi_nhan || document.getElementById('inputTenNguoiNhan').value;
    const recipientPhone = d.dien_thoai_nhan || document.getElementById('inputDienThoaiNhan').value;
    const recipientAddress = d.dia_chi_nhan || document.getElementById('inputDiaChiNhan').value;
    const distanceKm = d.shipping_distance || currentDistanceKm;
    const paymentMethod = d.phuong_thuc_tt || 'Chuyển khoản VietQR / PayOS';

    const goodsTotal = d.cart_total || cartTotalVal;
    const shippingFee = (d.shipping_fee !== undefined) ? d.shipping_fee : currentShippingFee;
    const totalAmount = d.tong_tien || (goodsTotal + shippingFee);
    const depositAmount = d.tien_coc || currentDepositAmount;
    const remainingAmount = d.con_lai || (totalAmount - depositAmount);
    const depositPercent = d.tile_coc || currentDepositPercent;

    document.getElementById('printOrderCode').textContent = 'Số: #' + orderCode;
    document.getElementById('printOrderDate').textContent = 'Ngày lập: ' + orderDate;
    document.getElementById('printRecipientName').textContent = recipientName;
    document.getElementById('printRecipientPhone').textContent = recipientPhone;
    document.getElementById('printRecipientAddress').textContent = recipientAddress;
    document.getElementById('printDistanceText').textContent = distanceKm + ' km đường bộ';
    document.getElementById('printPaymentMethod').textContent = paymentMethod;

    document.getElementById('printGoodsTotal').textContent = new Intl.NumberFormat('vi-VN').format(goodsTotal) + ' đ';
    document.getElementById('printShippingFee').textContent = (shippingFee === 0) ? 'MIỄN PHÍ' : new Intl.NumberFormat('vi-VN').format(shippingFee) + ' đ';
    document.getElementById('printTotalAmount').textContent = new Intl.NumberFormat('vi-VN').format(totalAmount) + ' đ';
    document.getElementById('printDepositPercent').textContent = depositPercent + '%';
    document.getElementById('printDepositAmount').textContent = new Intl.NumberFormat('vi-VN').format(depositAmount) + ' đ';
    document.getElementById('printRemainingAmount').textContent = new Intl.NumberFormat('vi-VN').format(remainingAmount) + ' đ';
    document.getElementById('printSignCustomer').textContent = recipientName;

    // Đọc số tiền bằng chữ
    document.getElementById('printDepositWords').textContent = convertNumberToVietnameseWords(depositAmount);
    document.getElementById('printRemainingWords').textContent = convertNumberToVietnameseWords(remainingAmount);

    // Điền bảng danh sách sản phẩm
    const tbody = document.getElementById('printItemsTableBody');
    tbody.innerHTML = '';

    const items = d.items || [];
    if (items.length > 0) {
        items.forEach((item, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">${idx + 1}</td>
                <td style="border: 1px solid #000; padding: 5px 8px;">
                    <strong>${item.ten_sanpham}</strong>
                    ${item.chat_lieu ? `<div style="font-size: 8.5pt; color: #555;">Chất liệu: ${item.chat_lieu}</div>` : ''}
                </td>
                <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">Bộ/Chiếc</td>
                <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">${item.soluong}</td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right;">${new Intl.NumberFormat('vi-VN').format(item.gia_ban)} đ</td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right; font-weight: bold;">${new Intl.NumberFormat('vi-VN').format(item.thanhtien || (item.gia_ban * item.soluong))} đ</td>
            `;
            tbody.appendChild(tr);
        });
    } else {
        // Fallback: Lấy các sản phẩm đang hiển thị trên cột tóm tắt bên phải
        const orderItemEls = document.querySelectorAll('.order-items-list > div');
        if (orderItemEls.length > 0) {
            orderItemEls.forEach((el, idx) => {
                const name = el.querySelector('h6')?.textContent.trim() || 'Tác phẩm đồ gỗ nội thất';
                const priceText = el.querySelector('span.text-danger')?.textContent.trim() || '0 đ';
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">${idx + 1}</td>
                    <td style="border: 1px solid #000; padding: 5px 8px;"><strong>${name}</strong></td>
                    <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">Bộ/Chiếc</td>
                    <td style="border: 1px solid #000; padding: 5px 4px; text-align: center;">1</td>
                    <td style="border: 1px solid #000; padding: 5px 8px; text-align: right;">${priceText}</td>
                    <td style="border: 1px solid #000; padding: 5px 8px; text-align: right; font-weight: bold;">${priceText}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    }
}

function printOrderInvoice() {
    preparePrintableInvoice(pendingOrderData);
    window.print();
}

function showOrderSuccessModal(data) {
    pendingOrderData = data;
    document.getElementById('successOrderCode').textContent = '#' + (data.order_code || data.id_hoadon);
    document.getElementById('successOrderDate').textContent = data.ngay_dat || new Date().toLocaleString('vi-VN');
    document.getElementById('successPaymentMethod').textContent = data.phuong_thuc_tt || 'VietQR';
    document.getElementById('successRecipientName').textContent = data.ten_nguoi_nhan;
    document.getElementById('successRecipientPhone').textContent = data.dien_thoai_nhan;
    document.getElementById('successDistanceText').textContent = (data.shipping_distance || currentDistanceKm) + ' km từ tiệm mộc';
    document.getElementById('successRecipientAddress').textContent = data.dia_chi_nhan;

    document.getElementById('successGoodsTotal').textContent = new Intl.NumberFormat('vi-VN').format(data.cart_total || cartTotalVal) + ' đ';
    const shipFee = (data.shipping_fee !== undefined) ? data.shipping_fee : currentShippingFee;
    document.getElementById('successShippingFee').textContent = (shipFee === 0) ? 'MIỄN PHÍ' : new Intl.NumberFormat('vi-VN').format(shipFee) + ' đ';
    document.getElementById('successTotalAmount').textContent = new Intl.NumberFormat('vi-VN').format(data.tong_tien || currentFinalTotal) + ' đ';
    document.getElementById('successDepositAmount').textContent = new Intl.NumberFormat('vi-VN').format(data.tien_coc || currentDepositAmount) + ' đ';
    document.getElementById('successRemainingAmount').textContent = new Intl.NumberFormat('vi-VN').format(data.con_lai || currentRemainingAmount) + ' đ';
    document.getElementById('successDepositPercent').textContent = (data.tile_coc || currentDepositPercent) + '%';

    // Bắn pháo hoa chúc mừng
    if (typeof confetti === 'function') {
        confetti({
            particleCount: 130,
            spread: 85,
            origin: { y: 0.6 }
        });
    }

    // Chuẩn bị sẵn mẫu hóa đơn A4
    preparePrintableInvoice(data);

    const modal = new bootstrap.Modal(document.getElementById('orderSuccessInPlaceModal'));
    modal.show();
}

// Khởi tạo bản đồ khi trang tải xong
document.addEventListener('DOMContentLoaded', function() {
    initOrderMap();
});
</script>