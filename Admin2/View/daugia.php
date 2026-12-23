<!-- QUẢN LÝ ĐẤU GIÁ, ĐIỀU PHỐI TOP 3 & LỊCH SỬ NGƯỜI ĐÃ ĐẤU GIÁ (daugia.php) -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Quản Lý Sàn Đấu Giá & Lịch Sử Người Đã Đấu Giá</h4>
        <span class="text-muted small">Kiểm soát phiên đấu giá, điều phối quyền mua Top 3 (24h → 12h → 6h) và tra cứu lịch sử người tham gia</span>
    </div>
    <button type="button" class="btn btn-admin-gold" data-bs-toggle="modal" data-bs-target="#modalThemPhien">
        <i class="fas fa-plus-circle me-1"></i> Tạo Phiên Đấu Giá Mới
    </button>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss rounded-3 py-2 small mb-4"><i class="fas fa-check-circle me-1"></i> <?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
    <div class="alert alert-danger alert-auto-dismiss rounded-3 py-2 small mb-4"><i class="fas fa-exclamation-triangle me-1"></i> <?= htmlspecialchars($_GET['err']) ?></div>
<?php endif; ?>

<!-- THANH CHUYỂN TAB QUẢN TRỊ ĐẤU GIÁ & LỊCH SỬ NGƯỜI ĐẤU GIÁ -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="index.php?action=daugia&tab=sessions" class="btn rounded-pill px-4 fw-bold <?= ($tab === 'sessions') ? 'btn-dark text-warning shadow-sm' : 'btn-outline-dark' ?>">
        <i class="fas fa-gavel me-1"></i> Danh Sách Phiên & Điều Phối Top 3 (<?= count($danhsach_phien) ?>)
    </a>
    <a href="index.php?action=daugia&tab=bidders" class="btn rounded-pill px-4 fw-bold <?= ($tab === 'bidders') ? 'btn-dark text-warning shadow-sm' : 'btn-outline-dark' ?>">
        <i class="fas fa-users me-1"></i> Danh Sách Người Đã Đấu Giá (<?= count($thongke_nguoi_dau) ?> người)
    </a>
    <a href="index.php?action=daugia&tab=all_bids" class="btn rounded-pill px-4 fw-bold <?= ($tab === 'all_bids') ? 'btn-dark text-warning shadow-sm' : 'btn-outline-dark' ?>">
        <i class="fas fa-history me-1"></i> Nhật Ký Tất Cả Lượt Đấu Giá Toàn Sàn (<?= count($lichsu_toan_san) ?> lượt)
    </a>
</div>

<?php if ($tab === 'sessions'): ?>
<!-- ======================================================================= -->
<!-- TAB 1: DANH SÁCH PHIÊN ĐẤU GIÁ & ĐIỀU PHỐI TOP 3 (24H -> 12H -> 6H)     -->
<!-- ======================================================================= -->
<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 75px;">Mã phiên</th>
                        <th>Hiện vật đấu giá</th>
                        <th>Khởi điểm / Bước giá</th>
                        <th>Giá hiện tại / Chốt</th>
                        <th>Thời gian diễn ra</th>
                        <th class="text-center">Lượt đấu</th>
                        <th>Trạng thái</th>
                        <th>Top 3 & Quyền Thanh Toán</th>
                        <th style="width: 210px;" class="text-center">Thao tác & Điều phối</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danhsach_phien)): ?>
                        <?php foreach ($danhsach_phien as $phien): ?>
                            <tr>
                                <td class="fw-bold text-danger">#DG-<?= $phien['id_daugia'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($phien['hinh_anh']) ?>" class="table-thumb" alt="">
                                        <div>
                                            <a href="index.php?action=daugia_detail&id=<?= $phien['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                <?= htmlspecialchars($phien['ten_sanpham']) ?>
                                            </a>
                                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($phien['ten_loai']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="d-block small">Sàn: <strong><?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ</strong></span>
                                    <span class="d-block small text-warning">Bước: +<?= number_format($phien['buoc_gia'], 0, ',', '.') ?> đ</span>
                                </td>
                                <td>
                                    <span class="fw-bold fs-6 text-danger"><?= number_format($phien['gia_hien_tai'], 0, ',', '.') ?> đ</span>
                                    <?php if (!empty($phien['gia_mua_ngay'])): ?>
                                        <small class="d-block text-muted">Mua ngay: <?= number_format($phien['gia_mua_ngay'], 0, ',', '.') ?> đ</small>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <span>Bắt đầu: <?= date('d/m/Y H:i', strtotime($phien['thoi_gian_bat_dau'])) ?></span><br>
                                    <span>Kết thúc: <?= date('d/m/Y H:i', strtotime($phien['thoi_gian_ket_thuc'])) ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?action=daugia_detail&id=<?= $phien['id_daugia'] ?>" class="badge bg-primary text-decoration-none d-inline-block mb-1">
                                        <?= $phien['so_luot_dau'] ?> lượt bid
                                    </a>
                                    <div class="small text-muted"><?= $phien['so_nguoi_dau'] ?? 0 ?> người đấu</div>
                                </td>
                                <td>
                                    <?php
                                        $stt = $phien['trang_thai'];
                                        if ($stt == 0) echo '<span class="badge-status badge-auction-upcoming">Sắp mở sàn</span>';
                                        elseif ($stt == 1) echo '<span class="badge-status badge-auction-live">Đang diễn ra</span>';
                                        elseif ($stt == 2) echo '<span class="badge-status badge-completed">Đã chốt phiên</span>';
                                        elseif ($stt == 3) echo '<span class="badge-status badge-auction-ended">Đã hủy/Hết giờ</span>';
                                    ?>
                                </td>
                                <td style="min-width: 210px;">
                                    <?php if (!empty($phien['ten_nguoi_thang'])): ?>
                                        <div class="small mb-1">
                                            <span class="badge bg-success"><i class="fas fa-crown me-1"></i> Hạng 1: <?= htmlspecialchars($phien['ten_nguoi_thang']) ?></span>
                                        </div>
                                        <?php if (!empty($phien['ten_hang_2'])): ?>
                                            <div class="small mb-1">
                                                <span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Hạng 2: <?= htmlspecialchars($phien['ten_hang_2']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($phien['ten_hang_3'])): ?>
                                            <div class="small mb-1">
                                                <span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Hạng 3: <?= htmlspecialchars($phien['ten_hang_3']) ?></span>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Trạng thái người đang giữ quyền thanh toán -->
                                        <?php if (($phien['trang_thai_tt'] ?? '') === 'paid'): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-success-subtle text-success border border-success">
                                                    <i class="fas fa-check-double me-1"></i> Đã thanh toán (<?= htmlspecialchars($phien['ten_nguoi_duoc_mua'] ?? $phien['ten_nguoi_thang']) ?>)
                                                </span>
                                            </div>
                                        <?php elseif (!empty($phien['ten_nguoi_duoc_mua'])): ?>
                                            <div class="mt-1 p-1 rounded-2 bg-warning-subtle border border-warning small">
                                                <div class="fw-bold text-dark">
                                                    <i class="fas fa-bolt text-danger"></i> Quyền mua: <?= htmlspecialchars($phien['ten_nguoi_duoc_mua']) ?>
                                                    <?php
                                                        $loai = $phien['loai_nguoi_mua'] ?? 'winner';
                                                        if ($loai === 'winner') echo '(Hạng 1 - 24h)';
                                                        elseif ($loai === 'runner_up') echo '(Hạng 2 - 12h Giá gốc)';
                                                        elseif ($loai === 'third_place') echo '(Hạng 3 - 6h Giá gốc)';
                                                    ?>
                                                </div>
                                                <div class="text-danger fw-bold">
                                                    Giá mua: <?= number_format($phien['gia_duoc_mua'] ?: $phien['gia_hien_tai'], 0, ',', '.') ?> đ
                                                </div>
                                                <?php if (!empty($phien['han_thanh_toan'])): ?>
                                                    <div class="text-muted" style="font-size: 0.72rem;">
                                                        Hạn TT: <?= date('H:i d/m/Y', strtotime($phien['han_thanh_toan'])) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif (($phien['trang_thai_tt'] ?? '') === 'expired'): ?>
                                            <span class="badge bg-danger mt-1">Đã quá hạn thanh toán cả Top 3</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">Chưa chốt người thắng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap justify-content-center gap-1">
                                        <a href="index.php?action=daugia_detail&id=<?= $phien['id_daugia'] ?>" class="btn btn-sm btn-outline-primary" title="Chi tiết phiên & Lịch sử người đấu giá">
                                            <i class="fas fa-list-ol me-1"></i> Chi tiết
                                        </a>

                                        <?php if ($phien['trang_thai'] == 1): ?>
                                            <a href="index.php?action=daugia&act=end_early&id=<?= $phien['id_daugia'] ?>" 
                                               class="btn btn-sm btn-warning text-dark fw-bold" 
                                               title="Kết thúc sớm phiên đấu giá và chốt Top 3"
                                               onclick="return confirm('Bạn muốn KẾT THÚC SỚM phiên #DG-<?= $phien['id_daugia'] ?> và trao quyền thanh toán 24h cho người đang dẫn đầu?')">
                                                <i class="fas fa-stop-circle"></i> Chốt sớm
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($phien['trang_thai'] == 2 && ($phien['trang_thai_tt'] ?? '') !== 'paid'): ?>
                                            <?php if (!empty($phien['id_hang_2']) && ($phien['loai_nguoi_mua'] ?? '') !== 'runner_up'): ?>
                                                <a href="index.php?action=daugia&act=pass_runner_up&id=<?= $phien['id_daugia'] ?>" 
                                                   class="btn btn-sm btn-info text-dark fw-bold" 
                                                   title="Chuyển quyền mua cho Hạng 2 (Mua giá gốc trong 12 giờ)"
                                                   onclick="return confirm('Chuyển quyền mua cho Hạng 2 (<?= htmlspecialchars($phien['ten_hang_2']) ?>) với GIÁ KHỞI ĐIỂM <?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ trong 12 giờ?')">
                                                    <i class="fas fa-share"></i> Hạng 2 (12h)
                                                </a>
                                            <?php endif; ?>

                                            <?php if (!empty($phien['id_hang_3']) && ($phien['loai_nguoi_mua'] ?? '') !== 'third_place'): ?>
                                                <a href="index.php?action=daugia&act=pass_third_place&id=<?= $phien['id_daugia'] ?>" 
                                                   class="btn btn-sm btn-warning text-dark fw-bold" 
                                                   title="Chuyển quyền mua cho Hạng 3 (Mua giá gốc trong 6 giờ)"
                                                   onclick="return confirm('Chuyển quyền mua cho Hạng 3 (<?= htmlspecialchars($phien['ten_hang_3']) ?>) với GIÁ KHỞI ĐIỂM <?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ trong 6 giờ?')">
                                                    <i class="fas fa-forward"></i> Hạng 3 (6h)
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa phiên" onclick="confirmDelete('index.php?action=daugia&act=delete&id=<?= $phien['id_daugia'] ?>')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Chưa có phiên đấu giá nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php elseif ($tab === 'bidders'): ?>
<!-- ======================================================================= -->
<!-- TAB 2: DANH SÁCH & THỐNG KÊ NGƯỜI ĐÃ ĐẤU GIÁ TRÊN TOÀN SÀN              -->
<!-- ======================================================================= -->
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-serif"><i class="fas fa-user-check text-warning me-2"></i> Bảng Tổng Hợp Những Người Đã Tham Gia Đấu Giá</h5>
        <span class="badge bg-dark text-warning"><?= count($thongke_nguoi_dau) ?> thành viên đã đặt giá</span>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Mã KH</th>
                        <th>Họ và tên người đấu giá</th>
                        <th>Thông tin liên hệ</th>
                        <th class="text-center">Số phiên tham gia</th>
                        <th class="text-center">Tổng lượt đặt giá</th>
                        <th>Mức giá cao nhất đã trả</th>
                        <th>Thành tích Top 3</th>
                        <th>Lần đặt giá gần nhất</th>
                        <th class="text-center">Xem lịch sử chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($thongke_nguoi_dau)): ?>
                        <?php foreach ($thongke_nguoi_dau as $nd): ?>
                            <tr>
                                <td class="fw-bold">#KH-<?= $nd['id_khachhang'] ?></td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($nd['ten_khachhang']) ?></strong>
                                    <?php if ($nd['trang_thai'] == 1): ?>
                                        <span class="badge bg-success-subtle text-success border small">Tài khoản hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border small">Đang khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <div><i class="fas fa-envelope text-muted me-1"></i> <?= htmlspecialchars($nd['email']) ?></div>
                                    <div><i class="fas fa-phone text-muted me-1"></i> <?= htmlspecialchars($nd['dien_thoai'] ?? 'Chưa cập nhật') ?></div>
                                    <div class="text-muted text-truncate" style="max-width: 200px;"><i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($nd['dia_chi'] ?? '') ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6"><?= $nd['so_phien_tham_gia'] ?> phiên</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger fs-6"><?= $nd['tong_luot_bid'] ?> lượt bid</span>
                                </td>
                                <td class="fw-bold text-danger fs-6">
                                    <?= number_format($nd['muc_gia_cao_nhat'], 0, ',', '.') ?> đ
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge bg-success" title="Số phiên thắng Hạng 1"><i class="fas fa-trophy me-1"></i> Hạng 1: <?= $nd['so_phien_thang'] ?></span>
                                        <span class="badge bg-info text-dark" title="Số lần đạt Á quân Hạng 2"><i class="fas fa-medal me-1"></i> Hạng 2: <?= $nd['so_lan_hang_2'] ?></span>
                                        <span class="badge bg-warning text-dark" title="Số lần đạt Hạng 3"><i class="fas fa-award me-1"></i> Hạng 3: <?= $nd['so_lan_hang_3'] ?></span>
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    <?= date('H:i:s d/m/Y', strtotime($nd['lan_dau_gan_nhat'])) ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="index.php?action=daugia&tab=all_bids&id_khachhang=<?= $nd['id_khachhang'] ?>" class="btn btn-sm btn-admin-gold rounded-pill px-3 fw-bold">
                                            <i class="fas fa-list-ul me-1"></i> Xem các lượt đấu
                                        </a>
                                        <a href="index.php?action=khachhang&view_history_id=<?= $nd['id_khachhang'] ?>" class="btn btn-sm btn-outline-dark rounded-pill px-2 ms-1" title="Xem trong Quản lý Khách hàng">
                                            <i class="fas fa-user-tag"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Chưa có người dùng nào tham gia đấu giá.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php elseif ($tab === 'all_bids'): ?>
<!-- ======================================================================= -->
<!-- TAB 3: NHẬT KÝ TOÀN BỘ LƯỢT ĐẶT GIÁ CỦA NGƯỜI DÙNG TRÊN TOÀN SÀN        -->
<!-- ======================================================================= -->
<div class="admin-card mb-4">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="m-0 font-serif"><i class="fas fa-history text-warning me-2"></i> Nhật Ký Chi Tiết Lịch Sử Người Đã Đấu Giá</h5>
        <form action="index.php" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="action" value="daugia">
            <input type="hidden" name="tab" value="all_bids">
            <select name="id_khachhang" class="form-select form-select-sm" style="width: 220px;" onchange="this.form.submit()">
                <option value="0">-- Tất cả người đấu giá --</option>
                <?php foreach ($thongke_nguoi_dau as $nd): ?>
                    <option value="<?= $nd['id_khachhang'] ?>" <?= ($filter_kh == $nd['id_khachhang']) ? 'selected' : '' ?>>
                        #KH-<?= $nd['id_khachhang'] ?>: <?= htmlspecialchars($nd['ten_khachhang']) ?> (<?= $nd['tong_luot_bid'] ?> lượt)
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="id_daugia" class="form-select form-select-sm" style="width: 240px;" onchange="this.form.submit()">
                <option value="0">-- Tất cả phiên đấu giá --</option>
                <?php foreach ($danhsach_phien as $p): ?>
                    <option value="<?= $p['id_daugia'] ?>" <?= ($filter_dg == $p['id_daugia']) ? 'selected' : '' ?>>
                        #DG-<?= $p['id_daugia'] ?>: <?= htmlspecialchars($p['ten_sanpham']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($filter_kh > 0 || $filter_dg > 0): ?>
                <a href="index.php?action=daugia&tab=all_bids" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Mã Bid</th>
                        <th>Người đấu giá</th>
                        <th>Phiên & Sản phẩm đấu giá</th>
                        <th>Mức giá đặt</th>
                        <th>Giá cao nhất phiên</th>
                        <th>Thời gian đặt</th>
                        <th>Trạng thái & Xếp hạng</th>
                        <th>Ghi chú</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lichsu_toan_san)): ?>
                        <?php foreach ($lichsu_toan_san as $ls): ?>
                            <tr>
                                <td class="fw-bold text-secondary">#BID-<?= $ls['id_lichsu'] ?></td>
                                <td>
                                    <a href="index.php?action=daugia&tab=all_bids&id_khachhang=<?= $ls['id_khachhang'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                        <i class="fas fa-user text-warning me-1"></i> <?= htmlspecialchars($ls['ten_khachhang']) ?> (#KH-<?= $ls['id_khachhang'] ?>)
                                    </a>
                                    <small class="text-muted d-block"><?= htmlspecialchars($ls['email']) ?></small>
                                    <small class="text-muted"><?= htmlspecialchars($ls['dien_thoai'] ?? '') ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($ls['hinh_anh']) ?>" class="table-thumb" alt="">
                                        <div>
                                            <a href="index.php?action=daugia_detail&id=<?= $ls['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                #DG-<?= $ls['id_daugia'] ?>: <?= htmlspecialchars($ls['ten_sanpham']) ?>
                                            </a>
                                            <span class="badge bg-light text-dark border small"><?= htmlspecialchars($ls['chat_lieu']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-danger fs-6"><?= number_format($ls['gia_dat'], 0, ',', '.') ?> đ</td>
                                <td class="fw-bold text-dark"><?= number_format($ls['gia_hien_tai'], 0, ',', '.') ?> đ</td>
                                <td class="small text-muted"><?= date('H:i:s d/m/Y', strtotime($ls['thoi_gian_dat'])) ?></td>
                                <td>
                                    <?php if ($ls['trang_thai_phien'] == 1): ?>
                                        <span class="badge bg-danger mb-1">Đang mở sàn</span><br>
                                        <?php if ($ls['id_nguoi_dan_dau'] == $ls['id_khachhang'] && (float)$ls['gia_dat'] >= (float)$ls['gia_hien_tai']): ?>
                                            <span class="badge bg-success"><i class="fas fa-crown me-1"></i> Đang dẫn đầu</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Bị vượt giá</span>
                                        <?php endif; ?>
                                    <?php elseif ($ls['trang_thai_phien'] == 2): ?>
                                        <?php if ($ls['id_nguoi_thang'] == $ls['id_khachhang']): ?>
                                            <span class="badge bg-success"><i class="fas fa-trophy me-1"></i> Thắng Hạng 1</span>
                                        <?php elseif (($ls['id_hang_2'] ?? 0) == $ls['id_khachhang']): ?>
                                            <span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Á Quân (Hạng 2)</span>
                                        <?php elseif (($ls['id_hang_3'] ?? 0) == $ls['id_khachhang']): ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Hạng 3</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Không trúng</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Đã đóng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($ls['ghi_chu'] ?? '') ?></td>
                                <td class="text-center">
                                    <a href="index.php?action=daugia_detail&id=<?= $ls['id_daugia'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fas fa-eye me-1"></i> Chi tiết phiên
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Chưa có dữ liệu lịch sử đặt giá nào phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL TẠO PHIÊN ĐẤU GIÁ MỚI -->
<div class="modal fade" id="modalThemPhien" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-dark text-white rounded-top-4">
                <h5 class="modal-title font-serif"><i class="fas fa-gavel text-warning me-2"></i> Thiết Lập Phiên Đấu Giá Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?action=daugia&act=create" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Chọn sản phẩm / Hiện vật cần đấu giá <span class="text-danger">*</span>:</label>
                        <select name="id_sanpham" class="form-select" required>
                            <option value="">-- Chọn sản phẩm đồ gỗ --</option>
                            <?php foreach ($danhsach_sp_daugia as $sp): ?>
                                <option value="<?= $sp['id_sanpham'] ?>">
                                    <?= htmlspecialchars($sp['ten_sanpham']) ?> (<?= htmlspecialchars($sp['chat_lieu']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Giá khởi điểm sàn <span class="text-danger">*</span>:</label>
                            <input type="number" name="gia_khoi_diem" class="form-control" placeholder="Nhập giá khởi điểm..." step="100000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Bước giá tối thiểu <span class="text-danger">*</span>:</label>
                            <input type="number" name="buoc_gia" class="form-control" placeholder="Nhập bước giá tối thiểu..." step="50000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Giá mua ngay kết thúc sớm:</label>
                            <input type="number" name="gia_mua_ngay" class="form-control" placeholder="Nhập giá mua ngay (nếu có)..." step="100000">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Thời gian bắt đầu mở sàn <span class="text-danger">*</span>:</label>
                            <input type="datetime-local" name="thoi_gian_bat_dau" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Thời gian kết thúc phiên <span class="text-danger">*</span>:</label>
                            <input type="datetime-local" name="thoi_gian_ket_thuc" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime('+3 days')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Trạng thái khởi tạo:</label>
                        <select name="trang_thai" class="form-select">
                            <option value="1">Mở sàn ngay (Đang diễn ra)</option>
                            <option value="0">Sắp diễn ra (Chờ tới giờ bắt đầu)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-admin-gold rounded-pill px-4 fw-bold">
                        <i class="fas fa-plus-circle me-1"></i> Khởi Tạo Phiên Đấu Giá
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
