<!-- PHÒNG ĐẤU GIÁ TRỰC TIẾP (daugiachitiet.php) -->
<div class="py-3" style="background: var(--bg-warm-light); border-bottom: 1px solid var(--border-wood);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-secondary">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="index.php?action=daugia" class="text-secondary">Sàn đấu giá</a></li>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($phien['ten_sanpham']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <!-- CỘT TRÁI: ẢNH SẢN PHẨM & MÔ TẢ KỸ THUẬT -->
        <div class="col-lg-6">
            <div class="detail-gallery-box mb-4">
                <div class="position-relative">
                    <img src="Content/imagetourdien/<?= htmlspecialchars($phien['hinh_anh']) ?>" class="detail-main-img" alt="<?= htmlspecialchars($phien['ten_sanpham']) ?>">
                    
                    <?php if ($phien['trang_thai'] == 1): ?>
                        <span class="auction-badge-status" style="top: 20px; left: 20px; font-size: 0.9rem; padding: 6px 16px;">
                            <i class="fas fa-circle text-white fa-xs"></i> ĐANG TRỰC TIẾP
                        </span>
                    <?php elseif ($phien['trang_thai'] == 2): ?>
                        <span class="auction-badge-status won" style="top: 20px; left: 20px; font-size: 0.9rem; padding: 6px 16px;">
                            <i class="fas fa-trophy"></i> PHIÊN ĐÃ KẾT THÚC THÀNH CÔNG
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- THÔNG TIN KỸ THUẬT & XUẤT XỨ -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #ffffff;">
                <h4 class="font-serif text-dark mb-3"><i class="fas fa-feather-alt text-warning me-2"></i> Thông Số Kỹ Thuật Đồ Gỗ</h4>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 35%;">Chất liệu gỗ:</th>
                                <td class="fw-bold text-dark"><?= nl2br(htmlspecialchars($phien['chat_lieu'])) ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tình trạng bảo tồn:</th>
                                <td><span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i><?= nl2br(htmlspecialchars($phien['tinh_trang'])) ?></span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kích thước:</th>
                                <td><?= nl2br(htmlspecialchars($phien['kich_thuoc'] ?? 'Liên hệ thẩm định')) ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Xuất xứ & Niên đại:</th>
                                <td><?= nl2br(htmlspecialchars($phien['xuat_xu'])) ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Mã phiên đấu giá:</th>
                                <td class="text-danger fw-bold">#DG-<?= str_pad($phien['id_daugia'], 5, '0', STR_PAD_LEFT) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h5 class="font-serif text-dark mt-4 mb-2">Mô tả tác phẩm từ chuyên gia:</h5>
                <p class="text-muted" style="line-height: 1.8;"><?= nl2br(htmlspecialchars($phien['mo_ta'])) ?></p>
            </div>
        </div>

        <!-- CỘT PHẢI: BẢNG ĐIỀU KHIỂN ĐẤU GIÁ LIVE & LỊCH SỬ BID -->
        <div class="col-lg-6">
            <div class="auction-live-panel">
                <div class="auction-live-header">
                    <div>
                        <span class="text-uppercase small tracking-wide" style="color: var(--gold-light);">Mã Phiên: #DG-<?= $phien['id_daugia'] ?></span>
                        <h2 class="font-serif m-0 text-white" style="font-size: 1.6rem;"><?= htmlspecialchars($phien['ten_sanpham']) ?></h2>
                    </div>
                    <div>
                        <span class="badge bg-warning text-dark px-3 py-2 fw-bold">
                            <i class="fas fa-layer-group me-1"></i> <?= htmlspecialchars($phien['ten_loai']) ?>
                        </span>
                    </div>
                </div>

                <!-- ĐỒNG HỒ ĐẾM NGƯỢC -->
                <div class="p-3 rounded-3 mb-3 text-center" style="background: rgba(0,0,0,0.3); border: 1px dashed var(--gold-accent);">
                    <div class="text-uppercase small text-warning mb-1 fw-bold">
                        <i class="far fa-clock me-1"></i> Thời gian còn lại của phiên (Tự động bù giờ +2 phút nếu có bid dưới 60s):
                    </div>
                    <?php if ($phien['trang_thai'] == 1 && $phien['giay_con_lai'] > 0): ?>
                        <div id="live-auction-timer" class="auction-timer fs-4 fw-bold" data-seconds="<?= $phien['giay_con_lai'] ?>" style="color: var(--gold-light);">
                            Đang tải bộ đếm...
                        </div>
                    <?php elseif ($phien['trang_thai'] == 2): ?>
                        <div class="text-success fs-5 fw-bold"><i class="fas fa-trophy me-1"></i> Phiên đã chốt người chiến thắng!</div>
                    <?php else: ?>
                        <div class="text-danger fs-5 fw-bold"><i class="fas fa-lock me-1"></i> Phiên đấu giá đã đóng</div>
                    <?php endif; ?>
                </div>

                <!-- GIÁ HIỆN TẠI -->
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: rgba(0,0,0,0.25);">
                            <small class="text-muted d-block">Giá khởi điểm sàn:</small>
                            <span class="fs-5 fw-bold text-white"><?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: rgba(0,0,0,0.25);">
                            <small class="text-muted d-block">Bước giá tối thiểu:</small>
                            <span class="fs-5 fw-bold text-warning">+<?= number_format($phien['buoc_gia'], 0, ',', '.') ?> đ</span>
                        </div>
                    </div>
                </div>

                <?php
                    $current_uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
                    $leader_uid = !empty($lichsu) ? (int)$lichsu[0]['id_khachhang'] : 0;
                    $is_leading_now = ($current_uid > 0 && $leader_uid === $current_uid);
                ?>

                <div class="p-3 rounded-3 mb-4" id="live-price-card" style="background: rgba(212, 175, 55, 0.15); border: 2px solid var(--gold-accent);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-uppercase fw-bold text-warning">
                            <?= ($phien['trang_thai'] == 2) ? '👑 Giá trúng đấu giá:' : '🔥 Giá cao nhất hiện tại:' ?>
                        </span>
                        <span class="badge bg-danger" id="live-bid-count"><i class="fas fa-users me-1"></i> <?= $phien['so_luot_dau'] ?> lượt tham gia</span>
                    </div>
                    <div class="auction-live-price-big">
                        <span id="live-current-price"><?= number_format($phien['gia_hien_tai'], 0, ',', '.') ?></span> <span style="font-size: 1.2rem; color: var(--gold-light);">VNĐ</span>
                    </div>

                    <div id="live-leader-alert" class="mt-2 <?= ($phien['trang_thai'] == 1 && $is_leading_now) ? '' : 'd-none' ?>">
                        <span class="badge bg-success px-3 py-2 fs-6">
                            <i class="fas fa-crown text-warning me-1"></i> Bạn đang là người trả giá cao nhất (Đang dẫn đầu)!
                        </span>
                    </div>
                    
                    <?php if ($phien['trang_thai'] == 2 && !empty($phien['ten_nguoi_thang'])): ?>
                        <div class="mt-2 text-success fw-bold">
                            <i class="fas fa-award me-1"></i> Người chiến thắng (Hạng 1): <?= htmlspecialchars($phien['ten_nguoi_thang']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- KHUNG QUYỀN MUA DÀNH CHO NGƯỜI THẮNG (24H) / Á QUÂN HẠNG 2 (12H GIÁ GỐC) / HẠNG 3 (6H GIÁ GỐC) -->
                <?php if ($phien['trang_thai'] == 2 && $current_uid > 0): ?>
                    <?php
                        $claimant_id = (int)($phien['id_nguoi_duoc_mua'] ?? $phien['id_nguoi_thang'] ?? 0);
                        $claim_type = $phien['loai_nguoi_mua'] ?? 'winner';
                        $claim_price = (float)($phien['gia_duoc_mua'] ?: $phien['gia_hien_tai']);
                        $pay_status = $phien['trang_thai_tt'] ?? 'unpaid';
                    ?>
                    <?php if ($claimant_id === $current_uid): ?>
                        <?php if ($pay_status === 'paid'): ?>
                            <div class="alert alert-success rounded-4 p-3 mb-4 border-2 border-success">
                                <h6 class="fw-bold mb-1"><i class="fas fa-check-double me-1"></i> Bạn đã thanh toán hoàn tất hiện vật đấu giá này!</h6>
                                <p class="small mb-2">Đơn hàng đấu giá của bạn đang được bộ phận vận chuyển xe tải chuẩn bị giao.</p>
                                <a href="index.php?action=profile&tab=orders" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                    <i class="fas fa-receipt me-1"></i> Xem trạng thái đơn hàng
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="p-4 rounded-4 mb-4 shadow-lg" style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.25) 0%, rgba(212, 175, 55, 0.25) 100%); border: 2px solid #ffd700;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning text-dark px-3 py-2 fw-bold">
                                        <?php if ($claim_type === 'winner'): ?>
                                            <i class="fas fa-trophy me-1"></i> QUYỀN MUA NGƯỜI THẮNG CUỘC (HẠNG 1 - 24 GIỜ)
                                        <?php elseif ($claim_type === 'runner_up'): ?>
                                            <i class="fas fa-medal me-1"></i> ĐƯỢC CHUYỂN QUYỀN Á QUÂN (HẠNG 2 - 12 GIỜ GIÁ GỐC)
                                        <?php else: ?>
                                            <i class="fas fa-award me-1"></i> ĐƯỢC CHUYỂN QUYỀN QUÝ QUÂN (HẠNG 3 - 6 GIỜ GIÁ GỐC)
                                        <?php endif; ?>
                                    </span>
                                    <?php if (!empty($phien['giay_con_lai_tt']) && $phien['giay_con_lai_tt'] > 0): ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-hourglass-half me-1"></i> Hạn TT: <span class="auction-timer" data-seconds="<?= $phien['giay_con_lai_tt'] ?>"></span>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($claim_type === 'runner_up' || $claim_type === 'third_place'): ?>
                                    <p class="small text-light mb-2">
                                        Người xếp hạng trên không hoàn tất thanh toán đúng hạn. Bạn được đặc quyền mua tác phẩm này với <strong>MỨC GIÁ KHỞI ĐIỂM GỐC</strong>!
                                    </p>
                                <?php else: ?>
                                    <p class="small text-light mb-2">
                                        Chúc mừng bạn đã chiến thắng phiên đấu giá! Vui lòng hoàn tất thủ tục thanh toán / đặt cọc vận chuyển trong thời hạn 24 giờ.
                                    </p>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center bg-dark bg-opacity-50 p-3 rounded-3 mb-3">
                                    <span class="text-warning small fw-bold">Mức giá thanh toán của bạn:</span>
                                    <span class="fs-4 fw-bold text-white"><?= number_format($claim_price, 0, ',', '.') ?> VNĐ</span>
                                </div>

                                <a href="index.php?action=hoadon&auction_id=<?= $phien['id_daugia'] ?>" class="btn btn-warning w-100 fw-bold py-3 rounded-pill text-dark shadow">
                                    <i class="fas fa-credit-card me-2"></i> THANH TOÁN & ĐỊNH VỊ GIAO HÀNG NGAY
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php elseif ((int)($phien['id_hang_2'] ?? 0) === $current_uid || (int)($phien['id_hang_3'] ?? 0) === $current_uid): ?>
                        <div class="alert alert-info rounded-3 small mb-4">
                            <i class="fas fa-info-circle me-1"></i> Bạn đang nằm trong <strong>Top 3 người trả giá cao nhất</strong> của phiên này. Nếu người dẫn đầu không thanh toán đúng thời hạn, hệ thống sẽ tự động chuyển quyền mua với <strong>Giá khởi điểm (<?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ)</strong> cho bạn!
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- FORM ĐẶT GIÁ (NẾU PHIÊN ĐANG MỞ) -->
                <?php if ($phien['trang_thai'] == 1 && $phien['giay_con_lai'] > 0): ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php
                            $gia_goi_y_1 = ($phien['so_luot_dau'] > 0) ? ($phien['gia_hien_tai'] + $phien['buoc_gia']) : $phien['gia_khoi_diem'];
                            $gia_goi_y_2 = $gia_goi_y_1 + $phien['buoc_gia'];
                            $gia_goi_y_3 = $gia_goi_y_1 + ($phien['buoc_gia'] * 2);
                        ?>
                        <div class="mb-3">
                            <label class="form-label text-warning small fw-bold">Chọn nhanh mức giá hợp lệ:</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" id="btn-quick-1" class="bid-quick-btn" onclick="setQuickBid(<?= $gia_goi_y_1 ?>)">
                                    +1 Bước: <?= number_format($gia_goi_y_1, 0, ',', '.') ?> đ
                                </button>
                                <button type="button" id="btn-quick-2" class="bid-quick-btn" onclick="setQuickBid(<?= $gia_goi_y_2 ?>)">
                                    +2 Bước: <?= number_format($gia_goi_y_2, 0, ',', '.') ?> đ
                                </button>
                                <button type="button" id="btn-quick-3" class="bid-quick-btn" onclick="setQuickBid(<?= $gia_goi_y_3 ?>)">
                                    +3 Bước: <?= number_format($gia_goi_y_3, 0, ',', '.') ?> đ
                                </button>
                            </div>
                        </div>

                        <form id="form-dat-gia" class="mb-4" data-auction-id="<?= $phien['id_daugia'] ?>" data-current-user="<?= $current_uid ?>">
                            <input type="hidden" name="id_daugia" value="<?= $phien['id_daugia'] ?>">
                            <div class="input-group input-group-lg mb-2">
                                <span class="input-group-text bg-dark text-warning border-warning"><i class="fas fa-gavel"></i></span>
                                <input type="number" id="input-gia-dat" name="gia_dat" class="form-control" 
                                       placeholder="Nhập mức giá bạn muốn trả (VNĐ)..." 
                                       min="<?= $gia_goi_y_1 ?>" step="<?= $phien['buoc_gia'] ?>" value="<?= $gia_goi_y_1 ?>" required>
                                <button class="btn btn-warning fw-bold px-4 text-dark" type="submit">
                                    <i class="fas fa-paper-plane me-1"></i> GỬI GIÁ ĐẤU
                                </button>
                            </div>
                            <small class="text-secondary">
                                * Lưu ý: Mức giá tối thiểu hợp lệ tiếp theo là: <strong id="min-next-bid-text"><?= number_format($gia_goi_y_1, 0, ',', '.') ?> VNĐ</strong>.
                            </small>
                        </form>

                        <?php if (!empty($phien['gia_mua_ngay'])): ?>
                            <div class="p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.2);">
                                <div>
                                    <span class="d-block small text-warning fw-bold">Giá mua ngay kết thúc sớm:</span>
                                    <span class="fs-5 fw-bold text-white"><?= number_format($phien['gia_mua_ngay'], 0, ',', '.') ?> VNĐ</span>
                                </div>
                                <a href="index.php?action=daugiachitiet&act=mua_ngay&id=<?= $phien['id_daugia'] ?>" 
                                   class="btn btn-danger btn-sm fw-bold px-3 py-2 rounded-pill" 
                                   onclick="return confirm('Bạn có chắc chắn muốn Mua Ngay và kết thúc sớm phiên đấu giá này với mức giá <?= number_format($phien['gia_mua_ngay'], 0, ',', '.') ?> VNĐ?')">
                                    <i class="fas fa-bolt me-1"></i> Mua Ngay Bây Giờ
                                </a>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="alert alert-warning text-center rounded-3 mb-4" id="guest-auction-box" data-auction-id="<?= $phien['id_daugia'] ?>">
                            <i class="fas fa-lock me-1"></i> Vui lòng <a href="index.php?action=login" class="fw-bold text-dark text-decoration-underline">Đăng Nhập</a> hoặc <a href="index.php?action=registration" class="fw-bold text-dark text-decoration-underline">Đăng Ký Tài Khoản</a> để tham gia đặt giá phiên đấu giá này.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-secondary text-center rounded-3 mb-4">
                        <i class="fas fa-info-circle me-1"></i> Phiên đấu giá này không còn nhận thêm mức giá đặt mới.
                    </div>
                <?php endif; ?>

                <!-- BẢNG LỊCH SỬ ĐẶT GIÁ (BID LOG) -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0 text-white font-serif"><i class="fas fa-history text-warning me-2"></i> Lịch Sử Trả Giá Của Sàn</h5>
                    <span class="small text-success"><i class="fas fa-sync-alt fa-spin me-1"></i> Đồng bộ trực tiếp</span>
                </div>
                <div class="bidding-log-table">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Người đấu</th>
                                <th>Mức giá trả</th>
                                <th>Thời gian</th>
                            </tr>
                        </thead>
                        <tbody id="live-bid-tbody">
                            <?php if (!empty($lichsu)): ?>
                                <?php $rank = 1; foreach ($lichsu as $bid): ?>
                                    <?php
                                        $name = $bid['ten_khachhang'] ?? 'Khách';
                                        $masked = mb_substr($name, 0, 3, 'UTF-8') . '***' . mb_substr($name, -2, 2, 'UTF-8');
                                        $is_me = ($current_uid > 0 && (int)$bid['id_khachhang'] === $current_uid);
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if ($rank == 1): ?>
                                                <i class="fas fa-crown text-warning me-1" title="Đang dẫn đầu"></i>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($masked) ?>
                                            <?php if ($is_me): ?>
                                                <span class="badge bg-warning text-dark ms-1">Bạn</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold <?= ($rank == 1) ? 'text-warning' : 'text-light' ?>">
                                            <?= number_format($bid['gia_dat'], 0, ',', '.') ?> đ
                                        </td>
                                        <td class="text-secondary small">
                                            <?= date('H:i:s d/m/Y', strtotime($bid['thoi_gian_dat'])) ?>
                                        </td>
                                    </tr>
                                <?php $rank++; endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-secondary">
                                        Chưa có lượt đặt giá nào. Hãy là người mở sàn đầu tiên!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- QUY CHẾ ĐẤU GIÁ NHANH (TOP 3 & ANTI-SNIPING) -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mt-4" style="background: #ffffff;">
                <h5 class="font-serif text-dark mb-2"><i class="fas fa-shield-alt text-warning me-2"></i> Quy Chế Đấu Giá Minh Bạch & Bàn Giao Quyền Mua</h5>
                <ul class="small text-muted mb-0 ps-3">
                    <li class="mb-1"><strong>Chống tự nâng giá:</strong> Người đang dẫn đầu không cần đặt giá đè lên chính mình.</li>
                    <li class="mb-1"><strong>Chống bắn tỉa phút chót (Anti-Sniping):</strong> Mọi lượt đặt giá trong <strong>60 giây cuối</strong> sẽ tự động cộng thêm <strong>+2 phút bù giờ</strong> để đảm bảo công bằng.</li>
                    <li class="mb-1"><strong>Quyền thanh toán Top 3 (24h → 12h → 6h):</strong>
                        <ul class="mt-1">
                            <li><strong>Hạng 1 (Người thắng):</strong> Có <strong>24 giờ</strong> để thanh toán theo mức giá thắng cuộc.</li>
                            <li><strong>Hạng 2 (Á quân):</strong> Nếu Hạng 1 bỏ cọc/quá hạn, Hạng 2 được chuyển quyền mua với <strong>GIÁ KHỞI ĐIỂM GỐC</strong> trong <strong>12 giờ</strong>.</li>
                            <li><strong>Hạng 3 (Quý quân):</strong> Nếu Hạng 2 quá hạn, Hạng 3 được chuyển quyền mua với <strong>GIÁ KHỞI ĐIỂM GỐC</strong> trong <strong>6 giờ</strong>.</li>
                        </ul>
                    </li>
                    <li>Mọi thắc mắc xin liên hệ bộ phận giám sát đấu giá: <strong>0901.234.567</strong>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
