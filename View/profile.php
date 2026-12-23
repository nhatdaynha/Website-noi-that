<!-- TRANG CÁ NHÂN & LỊCH SỬ ĐẤU GIÁ (profile.php) -->
<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Tài khoản của tôi</li>
            </ol>
        </nav>
        <h1 class="font-serif text-white m-0"><i class="fas fa-user-circle text-warning me-2"></i> Hồ Sơ Thành Viên & Lịch Sử Hoạt Động</h1>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <!-- CỘT TRÁI: MENU QUẢN LÝ -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center mb-4" style="background: #ffffff;">
                <div class="brand-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                    <i class="fas fa-user"></i>
                </div>
                <h5 class="font-serif text-dark mb-1"><?= htmlspecialchars($user_info['ten_khachhang']) ?></h5>
                <p class="text-muted small mb-3"><?= htmlspecialchars($user_info['email']) ?></p>
                <span class="badge bg-warning text-dark px-3 py-2 fw-bold">Thành Viên VIP Đấu Giá</span>
            </div>

            <div class="list-group shadow-sm rounded-4 border-0 overflow-hidden">
                <a href="index.php?action=profile&tab=info" class="list-group-item list-group-item-action py-3 <?= ($tab === 'info') ? 'active bg-dark border-dark' : '' ?>">
                    <i class="fas fa-user-cog text-warning me-2"></i> Thông tin tài khoản
                </a>
                <a href="index.php?action=profile&tab=auctions" class="list-group-item list-group-item-action py-3 <?= ($tab === 'auctions') ? 'active bg-dark border-dark' : '' ?>">
                    <i class="fas fa-gavel text-warning me-2"></i> Lịch sử đấu giá của tôi
                </a>
                <a href="index.php?action=profile&tab=orders" class="list-group-item list-group-item-action py-3 <?= ($tab === 'orders') ? 'active bg-dark border-dark' : '' ?>">
                    <i class="fas fa-receipt text-warning me-2"></i> Đơn hàng đã mua
                </a>
                <a href="index.php?action=login&act=logout" class="list-group-item list-group-item-action py-3 text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất tài khoản
                </a>
            </div>
        </div>

        <!-- CỘT PHẢI: NỘI DUNG THEO TAB -->
        <div class="col-lg-9">
            <?php if (isset($success_msg)): ?>
                <div class="alert alert-success rounded-3 mb-4"><?= htmlspecialchars($success_msg) ?></div>
            <?php endif; ?>

            <!-- TAB 1: THÔNG TIN TÀI KHOẢN -->
            <?php if ($tab === 'info'): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
                    <h4 class="font-serif text-dark mb-4"><i class="fas fa-user-edit text-warning me-2"></i> Cập Nhật Thông Tin Cá Nhân</h4>
                    
                    <form action="index.php?action=profile&act=update_info" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Họ và tên:</label>
                            <input type="text" name="ten_khachhang" class="form-control" value="<?= htmlspecialchars($user_info['ten_khachhang']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Email (Tên đăng nhập):</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user_info['email']) ?>" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Số điện thoại giao nhận:</label>
                            <input type="tel" name="dien_thoai" class="form-control" value="<?= htmlspecialchars($user_info['dien_thoai'] ?? '') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Địa chỉ nhận hàng mặc định:</label>
                            <textarea name="dia_chi" rows="2" class="form-control"><?= htmlspecialchars($user_info['dia_chi'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning fw-bold px-4 py-2 rounded-pill text-dark">
                            <i class="fas fa-save me-1"></i> Lưu Thay Đổi
                        </button>
                    </form>
                </div>

            <!-- TAB 2: LỊCH SỬ ĐẤU GIÁ CỦA TÔI -->
            <?php elseif ($tab === 'auctions'): ?>
                <!-- BẢNG 1: TỔNG HỢP THEO PHIÊN & QUYỀN MUA ƯU ĐÃI TOP 3 (24H -> 12H -> 6H) -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #ffffff;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h4 class="font-serif text-dark m-0"><i class="fas fa-trophy text-warning me-2"></i> Kết Quả Phiên Đấu Giá & Quyền Thanh Toán Của Tôi</h4>
                        <span class="badge bg-dark text-warning"><?= count($my_auction_sessions ?? []) ?> phiên đã tham gia</span>
                    </div>

                    <?php if (!empty($my_auction_sessions)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Phiên & Hiện vật</th>
                                        <th>Giá khởi điểm</th>
                                        <th>Giá cao nhất bạn trả</th>
                                        <th>Giá hiện tại / Chốt</th>
                                        <th>Kết quả & Xếp hạng</th>
                                        <th class="text-center">Hành động / Thanh toán</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_auction_sessions as $ses): ?>
                                        <?php
                                            $uid = (int)$_SESSION['user_id'];
                                            $is_claimant = ((int)($ses['id_nguoi_duoc_mua'] ?? 0) === $uid);
                                            $pay_price = (float)($ses['gia_duoc_mua'] ?: $ses['gia_hien_tai']);
                                        ?>
                                        <tr class="<?= ($is_claimant && ($ses['trang_thai_tt'] ?? '') !== 'paid') ? 'table-warning' : '' ?>">
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="Content/imagetourdien/<?= htmlspecialchars($ses['hinh_anh']) ?>" class="rounded-2" style="width: 55px; height: 55px; object-fit: cover;">
                                                    <div>
                                                        <a href="index.php?action=daugiachitiet&id=<?= $ses['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                            #DG-<?= $ses['id_daugia'] ?>: <?= htmlspecialchars($ses['ten_sanpham']) ?>
                                                        </a>
                                                        <span class="small text-muted"><?= htmlspecialchars($ses['chat_lieu']) ?> (<?= $ses['so_lan_toi_dat'] ?> lượt đặt)</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="small"><?= number_format($ses['gia_khoi_diem'], 0, ',', '.') ?> đ</td>
                                            <td class="fw-bold text-danger"><?= number_format($ses['gia_cao_nhat_cua_toi'], 0, ',', '.') ?> đ</td>
                                            <td class="fw-bold text-dark"><?= number_format($ses['gia_hien_tai'], 0, ',', '.') ?> đ</td>
                                            <td>
                                                <?php if ($ses['trang_thai'] == 1): ?>
                                                    <span class="badge bg-danger mb-1">Đang diễn ra</span><br>
                                                    <?php if ((int)$ses['id_nguoi_dan_dau'] === $uid): ?>
                                                        <span class="badge bg-success"><i class="fas fa-crown me-1"></i> Bạn đang dẫn đầu!</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Đã bị vượt giá</span>
                                                    <?php endif; ?>
                                                <?php elseif ($ses['trang_thai'] == 2): ?>
                                                    <?php if ((int)$ses['id_nguoi_thang'] === $uid): ?>
                                                        <span class="badge bg-success"><i class="fas fa-trophy me-1"></i> Thắng Cuộc (Hạng 1 - 24h)</span>
                                                    <?php elseif ((int)($ses['id_hang_2'] ?? 0) === $uid): ?>
                                                        <span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Á Quân (Hạng 2 - 12h Giá gốc)</span>
                                                    <?php elseif ((int)($ses['id_hang_3'] ?? 0) === $uid): ?>
                                                        <span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Quý Quân (Hạng 3 - 6h Giá gốc)</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Đã kết thúc (Không trúng)</span>
                                                    <?php endif; ?>

                                                    <?php if ($is_claimant): ?>
                                                        <?php if (($ses['trang_thai_tt'] ?? '') === 'paid'): ?>
                                                            <div class="mt-1"><span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán</span></div>
                                                        <?php else: ?>
                                                            <div class="mt-1 small fw-bold text-danger">
                                                                <i class="fas fa-bolt"></i> Quyền mua: <?= number_format($pay_price, 0, ',', '.') ?> đ
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Đã đóng</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($ses['trang_thai'] == 2 && $is_claimant && ($ses['trang_thai_tt'] ?? '') !== 'paid'): ?>
                                                    <a href="index.php?action=hoadon&auction_id=<?= $ses['id_daugia'] ?>" class="btn btn-warning btn-sm fw-bold rounded-pill text-dark px-3 shadow-sm mb-1 d-inline-block">
                                                        <i class="fas fa-credit-card me-1"></i> Thanh Toán Ngay
                                                    </a>
                                                    <br>
                                                <?php endif; ?>
                                                <a href="index.php?action=daugiachitiet&id=<?= $ses['id_daugia'] ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                                                    Vào phòng
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <p class="m-0">Bạn chưa tham gia phiên đấu giá nào.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- BẢNG 2: NHẬT KÝ TỪNG LƯỢT ĐẶT GIÁ CHI TIẾT CỦA TÔI -->
                <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #ffffff;">
                    <h4 class="font-serif text-dark mb-4"><i class="fas fa-gavel text-warning me-2"></i> Nhật Ký Chi Tiết Từng Lượt Đặt Giá Của Tôi</h4>

                    <?php if (!empty($my_bids)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sản phẩm đấu giá</th>
                                        <th>Mức giá đã đặt</th>
                                        <th>Thời gian đặt</th>
                                        <th>Trạng thái phiên</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_bids as $bid): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="Content/imagetourdien/<?= htmlspecialchars($bid['hinh_anh']) ?>" class="rounded-2" style="width: 50px; height: 50px; object-fit: cover;">
                                                    <div>
                                                        <a href="index.php?action=daugiachitiet&id=<?= $bid['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none">
                                                            <?= htmlspecialchars($bid['ten_sanpham']) ?>
                                                        </a>
                                                        <div class="small text-muted"><?= htmlspecialchars($bid['chat_lieu']) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-danger"><?= number_format($bid['gia_dat'], 0, ',', '.') ?> đ</td>
                                            <td class="small text-muted"><?= date('H:i:s d/m/Y', strtotime($bid['thoi_gian_dat'])) ?></td>
                                            <td>
                                                <?php if ($bid['trang_thai_phien'] == 1): ?>
                                                    <span class="badge bg-danger">Đang diễn ra</span>
                                                <?php elseif ($bid['trang_thai_phien'] == 2): ?>
                                                    <?php if ($bid['id_nguoi_thang'] == $_SESSION['user_id']): ?>
                                                        <span class="badge bg-success"><i class="fas fa-trophy me-1"></i> Bạn đã THẮNG (Hạng 1)!</span>
                                                    <?php elseif (($bid['id_hang_2'] ?? 0) == $_SESSION['user_id']): ?>
                                                        <span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Á Quân (Hạng 2)</span>
                                                    <?php elseif (($bid['id_hang_3'] ?? 0) == $_SESSION['user_id']): ?>
                                                        <span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Quý Quân (Hạng 3)</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Đã kết thúc</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Đã đóng</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="index.php?action=daugiachitiet&id=<?= $bid['id_daugia'] ?>" class="btn btn-outline-dark btn-sm rounded-pill">
                                                    Vào phòng
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-gavel fa-3x mb-3 text-secondary"></i>
                            <p>Bạn chưa tham gia phiên đấu giá nào.</p>
                            <a href="index.php?action=daugia" class="btn btn-warning rounded-pill fw-bold text-dark px-4">
                                Khám phá các phiên đang mở sàn
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

            <!-- TAB 3: ĐƠN HÀNG ĐÃ MUA -->
            <?php elseif ($tab === 'orders'): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #ffffff;">
                    <h4 class="font-serif text-dark mb-4"><i class="fas fa-receipt text-warning me-2"></i> Lịch Sử Đơn Hàng Của Tôi</h4>

                    <?php if (isset($success_msg)): ?>
                        <div class="alert alert-success rounded-3 mb-4"><i class="fas fa-check-circle me-1"></i> <?= htmlspecialchars($success_msg) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($my_orders)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Người nhận & SĐT</th>
                                        <th>Tổng tiền & Cọc</th>
                                        <th>Thanh toán</th>
                                        <th>Trạng thái</th>
                                        <th style="min-width: 140px;">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_orders as $ord): ?>
                                        <tr id="order-row-<?= $ord['id_hoadon'] ?>" data-id="<?= $ord['id_hoadon'] ?>" data-status="<?= $ord['trang_thai'] ?>" data-con-lai="<?= (float)$ord['con_lai'] ?>" data-da-tt="<?= (float)($ord['da_thanh_toan'] ?? $ord['tien_coc'] ?? 0) ?>">
                                            <td class="fw-bold text-danger">#HD-<?= str_pad($ord['id_hoadon'], 5, '0', STR_PAD_LEFT) ?></td>
                                            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($ord['ngay_dat'])) ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($ord['ten_nguoi_nhan']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($ord['dien_thoai_nhan']) ?></small>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?= number_format($ord['tong_tien'], 0, ',', '.') ?> đ</div>
                                                <?php if (isset($ord['tien_coc']) && (float)$ord['tien_coc'] > 0): ?>
                                                    <div class="small text-muted mt-1">Đã cọc: <?= number_format($ord['tien_coc'], 0, ',', '.') ?> đ</div>
                                                    <div class="small text-muted" id="cust-da-tt-<?= $ord['id_hoadon'] ?>">
                                                        Đã trả: <strong><?= number_format($ord['da_thanh_toan'] ?? $ord['tien_coc'], 0, ',', '.') ?> đ</strong>
                                                    </div>
                                                    <div id="cust-debt-wrapper-<?= $ord['id_hoadon'] ?>">
                                                        <?php if ((float)$ord['con_lai'] > 0): ?>
                                                            <div class="small text-danger fw-bold"><i class="fas fa-hand-holding-usd me-1"></i> Còn nợ: <span id="cust-con-lai-<?= $ord['id_hoadon'] ?>"><?= number_format($ord['con_lai'], 0, ',', '.') ?></span> đ</div>
                                                        <?php else: ?>
                                                            <div class="small text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Đã tất toán đủ</div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($ord['phuong_thuc_tt']) ?></span>
                                            </td>
                                            <td id="cust-status-badge-<?= $ord['id_hoadon'] ?>">
                                                <?php
                                                    $stt = $ord['trang_thai'];
                                                    if ($stt == 0) echo '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Chờ xác nhận</span>';
                                                    elseif ($stt == 1) echo '<span class="badge bg-info text-white"><i class="fas fa-check me-1"></i> Đã xác nhận</span>';
                                                    elseif ($stt == 2) echo '<span class="badge bg-primary"><i class="fas fa-shipping-fast me-1"></i> Đang giao hàng</span>';
                                                    elseif ($stt == 3) echo '<span class="badge bg-success"><i class="fas fa-check-double me-1"></i> Hoàn thành</span>';
                                                    elseif ($stt == 4) echo '<span class="badge bg-danger"><i class="fas fa-times me-1"></i> Đã hủy</span>';
                                                ?>
                                            </td>
                                            <td id="cust-action-cell-<?= $ord['id_hoadon'] ?>">
                                                <?php if (isset($ord['con_lai']) && (float)$ord['con_lai'] > 0 && $ord['trang_thai'] != 4): ?>
                                                    <button type="button" class="btn btn-warning btn-sm fw-bold rounded-pill shadow-sm text-dark px-3 py-1 btn-pay-debt" id="cust-pay-btn-<?= $ord['id_hoadon'] ?>" data-bs-toggle="modal" data-bs-target="#modalPayDebt<?= $ord['id_hoadon'] ?>">
                                                        <i class="fas fa-credit-card me-1"></i> Trả nốt tiền
                                                    </button>
                                                <?php elseif (isset($ord['tien_coc']) && (float)$ord['tien_coc'] > 0): ?>
                                                    <span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán 100%</span>
                                                <?php else: ?>
                                                    <span class="small text-muted">Đã thanh toán</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- MODAL THANH TOÁN TIỀN NỢ CÒN LẠI CHO TỪNG ĐƠN -->
                        <?php foreach ($my_orders as $ord): ?>
                            <?php if (isset($ord['con_lai']) && (float)$ord['con_lai'] > 0 && $ord['trang_thai'] != 4): ?>
                                <div class="modal fade" id="modalPayDebt<?= $ord['id_hoadon'] ?>" tabindex="-1" aria-labelledby="modalPayDebtLabel<?= $ord['id_hoadon'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 shadow">
                                            <div class="modal-header bg-dark text-white rounded-top-4">
                                                <h5 class="modal-title font-serif text-warning" id="modalPayDebtLabel<?= $ord['id_hoadon'] ?>">
                                                    <i class="fas fa-hand-holding-usd me-2"></i> Thanh Toán Tiền Còn Lại #HD-<?= str_pad($ord['id_hoadon'], 5, '0', STR_PAD_LEFT) ?>
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start">
                                                <!-- BẢNG TÀI CHÍNH ĐƠN HÀNG -->
                                                <div class="p-3 rounded-3 mb-3" style="background: #fdfaf5; border: 1.5px solid #ebd9c8;">
                                                    <div class="d-flex justify-content-between mb-1 small">
                                                        <span class="text-muted">Tổng giá trị đơn hàng:</span>
                                                        <strong><?= number_format($ord['tong_tien'], 0, ',', '.') ?> VNĐ</strong>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2 small">
                                                        <span class="text-muted">Đã thanh toán lũy kế:</span>
                                                        <span class="text-success fw-bold" id="modal-da-tt-display-<?= $ord['id_hoadon'] ?>"><?= number_format($ord['da_thanh_toan'] ?? $ord['tien_coc'], 0, ',', '.') ?> VNĐ</span>
                                                    </div>
                                                    <hr class="my-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="fw-bold text-dark">SỐ TIỀN CÒN LẠI CẦN TRẢ:</span>
                                                        <span class="fs-4 fw-bold text-danger" id="modal-con-lai-display-<?= $ord['id_hoadon'] ?>"><?= number_format($ord['con_lai'], 0, ',', '.') ?> VNĐ</span>
                                                    </div>
                                                </div>

                                                <!-- FORM THANH TOÁN (AJAX KHÔNG TẢI LẠI TRANG) -->
                                                <form id="formPayDebt<?= $ord['id_hoadon'] ?>" onsubmit="submitCustomerPayment(event, <?= $ord['id_hoadon'] ?>)">
                                                    <input type="hidden" name="id_hoadon" value="<?= $ord['id_hoadon'] ?>">

                                                    <!-- LỰA CHỌN PHƯƠNG THỨC THANH TOÁN -->
                                                    <div class="p-3 rounded-3 mb-3" style="background: #f8f9fa; border: 1.5px solid #e9ecef;">
                                                        <label class="form-label small fw-bold text-dark mb-2">Hình thức thanh toán đợt này <span class="text-danger">*</span>:</label>
                                                        
                                                        <div class="form-check p-2 rounded-2 mb-2 bg-white border">
                                                            <input class="form-check-input ms-1 me-2" type="radio" name="phuong_thuc" id="pt_ck_<?= $ord['id_hoadon'] ?>" value="Chuyển khoản" checked onchange="togglePaymentGuide(<?= $ord['id_hoadon'] ?>, 'ck')">
                                                            <label class="form-check-label w-100" for="pt_ck_<?= $ord['id_hoadon'] ?>">
                                                                <span class="fw-bold text-primary"><i class="fas fa-university me-1"></i> Chuyển khoản ngân hàng (MB Bank)</span>
                                                                <span class="d-block small text-success mt-1"><i class="fas fa-bolt me-1"></i> <strong>Hệ thống tự động trừ nợ ngay tức thì</strong></span>
                                                            </label>
                                                        </div>
                                                        
                                                        <div class="form-check p-2 rounded-2 bg-white border">
                                                            <input class="form-check-input ms-1 me-2" type="radio" name="phuong_thuc" id="pt_tm_<?= $ord['id_hoadon'] ?>" value="Tiền mặt" onchange="togglePaymentGuide(<?= $ord['id_hoadon'] ?>, 'tm')">
                                                            <label class="form-check-label w-100" for="pt_tm_<?= $ord['id_hoadon'] ?>">
                                                                <span class="fw-bold text-success"><i class="fas fa-truck me-1"></i> Tiền mặt khi xe tải giao hàng (COD)</span>
                                                                <span class="d-block small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> <strong>Giữ nguyên số nợ</strong>, thanh toán trực tiếp cho tài xế</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <!-- HƯỚNG DẪN CHUYỂN KHOẢN MB BANK -->
                                                    <div id="guide_ck_<?= $ord['id_hoadon'] ?>" class="p-3 rounded-3 mb-3 bg-light border">
                                                        <h6 class="fw-bold text-primary mb-2">
                                                            <i class="fas fa-university me-1"></i> Thông tin chuyển khoản MB Bank
                                                        </h6>
                                                        <div class="small mb-1">Ngân hàng: <strong>MB BANK (Quân Đội)</strong></div>
                                                        <div class="small mb-1">Số tài khoản: <strong class="text-danger fs-6">8888.9999.6868</strong></div>
                                                        <div class="small mb-1">Chủ tài khoản: <strong>CONG TY CO PHAN MOC CO XUA</strong></div>
                                                        <div class="small mb-0">Cú pháp chuyển khoản: <strong class="badge bg-warning text-dark fs-6">TATTOAN HD<?= $ord['id_hoadon'] ?></strong></div>
                                                    </div>

                                                    <!-- HƯỚNG DẪN TIỀN MẶT COD -->
                                                    <div id="guide_tm_<?= $ord['id_hoadon'] ?>" class="p-3 rounded-3 mb-3 d-none" style="background: #eef8f2; border: 1px solid #c2e7d0;">
                                                        <div class="small text-success fw-bold mb-1">
                                                            <i class="fas fa-truck me-1"></i> Thanh toán tiền mặt khi xe tải giao hàng
                                                        </div>
                                                        <div class="small text-muted">
                                                            Quý khách hẹn thanh toán tiền mặt khi tài xế giao hàng tới tận nhà. Số nợ vẫn được giữ nguyên cho tới khi thanh toán thực tế!
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Số tiền thanh toán đợt này (VNĐ) <span class="text-danger">*</span>:</label>
                                                        <input type="number" name="so_tien_chuyen" id="input_cust_amount_<?= $ord['id_hoadon'] ?>" class="form-control fw-bold text-danger fs-5" value="<?= (int)$ord['con_lai'] ?>" max="<?= (int)$ord['con_lai'] ?>" min="1" step="any" required>
                                                        <small class="text-muted fst-italic">Quý khách có thể sửa số tiền nếu chuyển lẻ tẻ một phần.</small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Ghi chú thanh toán:</label>
                                                        <input type="text" name="ghi_chu_khach" id="input_cust_note_<?= $ord['id_hoadon'] ?>" class="form-control form-control-sm" placeholder="VD: Tôi vừa chuyển đợt 5 triệu từ Vietcombank lúc 14h, hoặc Hẹn tài xế thu...">
                                                    </div>
                                                    <button type="submit" id="btn_cust_submit_<?= $ord['id_hoadon'] ?>" class="btn btn-warning w-100 fw-bold py-2 rounded-pill text-dark shadow-sm">
                                                        <i class="fas fa-paper-plane me-1"></i> XÁC NHẬN GỬI THANH TOÁN
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-shopping-bag fa-3x mb-3 text-secondary"></i>
                            <p>Bạn chưa có đơn hàng nào.</p>
                            <a href="index.php?action=sanpham" class="btn btn-warning rounded-pill fw-bold text-dark px-4">
                                Khám phá sản phẩm mua ngay
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- TOAST THÔNG BÁO POPUP THỜI GIAN THỰC CHO KHÁCH HÀNG -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div id="custToast" class="toast align-items-center text-white bg-dark border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2" id="custToastBody">
                <i class="fas fa-info-circle text-warning fs-5"></i>
                <span id="custToastText">Thông báo hệ thống</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
// Hàm hiển thị Toast thông báo đẹp mắt không che màn hình
function showCustToast(message, type = 'success') {
    const toastEl = document.getElementById('custToast');
    const toastText = document.getElementById('custToastText');
    const toastBody = document.getElementById('custToastBody');
    if (!toastEl || !toastText) return;

    toastEl.className = 'toast align-items-center text-white border-0 shadow-lg rounded-4';
    let icon = '<i class="fas fa-check-circle text-white fs-5"></i>';
    if (type === 'success') {
        toastEl.classList.add('bg-success');
    } else if (type === 'info') {
        toastEl.classList.add('bg-primary');
        icon = '<i class="fas fa-info-circle text-white fs-5"></i>';
    } else if (type === 'warning') {
        toastEl.classList.add('bg-warning', 'text-dark');
        icon = '<i class="fas fa-exclamation-triangle text-dark fs-5"></i>';
    } else {
        toastEl.classList.add('bg-danger');
        icon = '<i class="fas fa-times-circle text-white fs-5"></i>';
    }

    toastBody.innerHTML = `${icon} <span>${message}</span>`;
    const bsToast = new bootstrap.Toast(toastEl, { delay: 4500 });
    bsToast.show();
}

// Chuyển đổi hiển thị hướng dẫn khi chọn Chuyển khoản hoặc Tiền mặt
function togglePaymentGuide(orderId, type) {
    const guideCk = document.getElementById('guide_ck_' + orderId);
    const guideTm = document.getElementById('guide_tm_' + orderId);
    if (type === 'ck') {
        if (guideCk) guideCk.classList.remove('d-none');
        if (guideTm) guideTm.classList.add('d-none');
    } else {
        if (guideCk) guideCk.classList.add('d-none');
        if (guideTm) guideTm.classList.remove('d-none');
    }
}

// Hiệu ứng flash highlight dòng đơn hàng khi có cập nhật
function flashElement(el, color = '#d4edda') {
    if (!el) return;
    const oldBg = el.style.backgroundColor;
    const oldTransition = el.style.transition;
    el.style.transition = 'background-color 0.4s ease';
    el.style.backgroundColor = color;
    setTimeout(() => {
        el.style.backgroundColor = oldBg;
        setTimeout(() => { el.style.transition = oldTransition; }, 400);
    }, 1800);
}

// KHÁCH HÀNG XÁC NHẬN THANH TOÁN (AJAX - KHÔNG LOAD LẠI TRANG)
function submitCustomerPayment(e, idHoaDon) {
    e.preventDefault();
    const form = document.getElementById('formPayDebt' + idHoaDon);
    const btnSubmit = document.getElementById('btn_cust_submit_' + idHoaDon);
    if (!form) return;

    const fd = new FormData(form);
    const originalBtnHtml = btnSubmit ? btnSubmit.innerHTML : '';
    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang kết nối ngân hàng...';
    }

    fetch('index.php?action=profile&act=api_pay_installment', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalBtnHtml;
        }

        if (data.status) {
            // Đóng Modal thanh toán
            const modalEl = document.getElementById('modalPayDebt' + idHoaDon);
            if (modalEl) {
                const modalObj = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modalObj.hide();
            }

            const ord = data.order;
            const row = document.getElementById('order-row-' + idHoaDon);

            if (data.type === 'chuyen_khoan') {
                // CHUYỂN KHOẢN: Hệ thống tự động trừ nợ ngay lập tức!
                showCustToast(data.message, 'success');

                // Cập nhật số tiền đã trả trên bảng
                const daThuEl = document.getElementById('cust-da-tt-' + idHoaDon);
                if (daThuEl && ord) {
                    daThuEl.innerHTML = `Đã trả: <strong>${parseFloat(ord.da_thanh_toan || 0).toLocaleString('vi-VN')} đ</strong>`;
                }

                // Cập nhật số tiền nợ
                const debtWrapper = document.getElementById('cust-debt-wrapper-' + idHoaDon);
                const actionCell = document.getElementById('cust-action-cell-' + idHoaDon);
                const conLai = parseFloat(ord.con_lai || 0);

                if (conLai <= 0) {
                    if (debtWrapper) debtWrapper.innerHTML = '<div class="small text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Đã tất toán đủ</div>';
                    if (actionCell) actionCell.innerHTML = '<span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán 100%</span>';
                } else {
                    if (debtWrapper) {
                        debtWrapper.innerHTML = `<div class="small text-danger fw-bold"><i class="fas fa-hand-holding-usd me-1"></i> Còn nợ: <span id="cust-con-lai-${idHoaDon}">${conLai.toLocaleString('vi-VN')}</span> đ</div>`;
                    }
                    // Cập nhật lại số tiền còn lại trong modal
                    const modalConLaiDisplay = document.getElementById('modal-con-lai-display-' + idHoaDon);
                    if (modalConLaiDisplay) modalConLaiDisplay.innerText = conLai.toLocaleString('vi-VN') + ' VNĐ';
                    const inputAmount = document.getElementById('input_cust_amount_' + idHoaDon);
                    if (inputAmount) {
                        inputAmount.value = conLai;
                        inputAmount.max = conLai;
                    }
                }

                // Cập nhật dataset của dòng
                if (row) {
                    row.dataset.conLai = conLai;
                    row.dataset.daTt = parseFloat(ord.da_thanh_toan || 0);
                    flashElement(row, '#c3e6cb');
                }
            } else {
                // TIỀN MẶT: Giữ nguyên nợ, chỉ ghi nhận hẹn thanh toán COD cho tài xế
                showCustToast(data.message, 'info');
                if (row) flashElement(row, '#bee5eb');
            }
        } else {
            showCustToast(data.message || 'Có lỗi xảy ra, vui lòng thử lại!', 'danger');
        }
    })
    .catch(err => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalBtnHtml;
        }
        console.error('Lỗi thanh toán:', err);
        showCustToast('Không thể kết nối đến máy chủ!', 'danger');
    });
}

// BÊN KHÁCH HÀNG: POLLING ĐỒNG BỘ THỜI GIAN THỰC (LIVE SYNC 2 CHIỀU KHÔNG LOAD TRANG)
function syncCustomerOrdersRealtime() {
    fetch('index.php?action=profile&act=api_sync_orders')
    .then(r => r.json())
    .then(data => {
        if (!data || !data.status || !Array.isArray(data.orders)) return;

        data.orders.forEach(ord => {
            const row = document.getElementById('order-row-' + ord.id_hoadon);
            if (!row) return;

            let hasChanged = false;
            const currentStatus = parseInt(row.dataset.status);
            const newStatus = parseInt(ord.trang_thai);

            const currentConLai = parseFloat(row.dataset.conLai || 0);
            const newConLai = parseFloat(ord.con_lai || 0);

            const currentDaTt = parseFloat(row.dataset.daTt || 0);
            const newDaTt = parseFloat(ord.da_thanh_toan || ord.tien_coc || 0);

            // 1. Kiểm tra nếu Admin thay đổi trạng thái đơn hàng (Duyệt đơn, Đang giao, Hoàn thành...)
            if (currentStatus !== newStatus) {
                row.dataset.status = newStatus;
                hasChanged = true;
                const badgeCell = document.getElementById('cust-status-badge-' + ord.id_hoadon);
                if (badgeCell) {
                    let badgeHtml = '';
                    let statusLabel = '';
                    if (newStatus === 0) {
                        badgeHtml = '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Chờ xác nhận</span>';
                        statusLabel = 'Chờ xác nhận';
                    } else if (newStatus === 1) {
                        badgeHtml = '<span class="badge bg-info text-white"><i class="fas fa-check me-1"></i> Đã xác nhận</span>';
                        statusLabel = 'Đã xác nhận';
                    } else if (newStatus === 2) {
                        badgeHtml = '<span class="badge bg-primary"><i class="fas fa-shipping-fast me-1"></i> Đang giao hàng</span>';
                        statusLabel = 'Đang giao hàng xe tải';
                    } else if (newStatus === 3) {
                        badgeHtml = '<span class="badge bg-success"><i class="fas fa-check-double me-1"></i> Hoàn thành</span>';
                        statusLabel = 'Hoàn thành';
                    } else if (newStatus === 4) {
                        badgeHtml = '<span class="badge bg-danger"><i class="fas fa-times me-1"></i> Đã hủy</span>';
                        statusLabel = 'Đã hủy';
                    }
                    badgeCell.innerHTML = badgeHtml;
                    showCustToast(`Showroom vừa cập nhật đơn #HD-${String(ord.id_hoadon).padStart(5, '0')} sang: <b>${statusLabel}</b>`, 'info');
                }
            }

            // 2. Kiểm tra nếu Admin vừa ghi nhận thu tiền hoặc khách vừa chuyển khoản
            if (Math.abs(currentConLai - newConLai) > 0.01 || Math.abs(currentDaTt - newDaTt) > 0.01) {
                row.dataset.conLai = newConLai;
                row.dataset.daTt = newDaTt;
                hasChanged = true;

                // Cập nhật số tiền đã trả
                const daThuEl = document.getElementById('cust-da-tt-' + ord.id_hoadon);
                if (daThuEl) {
                    daThuEl.innerHTML = `Đã trả: <strong>${newDaTt.toLocaleString('vi-VN')} đ</strong>`;
                }

                // Cập nhật nợ
                const debtWrapper = document.getElementById('cust-debt-wrapper-' + ord.id_hoadon);
                const actionCell = document.getElementById('cust-action-cell-' + ord.id_hoadon);

                if (newConLai <= 0) {
                    if (debtWrapper) debtWrapper.innerHTML = '<div class="small text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Đã tất toán đủ</div>';
                    if (actionCell) actionCell.innerHTML = '<span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán 100%</span>';
                    showCustToast(`Đơn hàng #HD-${String(ord.id_hoadon).padStart(5, '0')} đã được tất toán 100%!`, 'success');
                } else {
                    if (debtWrapper) {
                        debtWrapper.innerHTML = `<div class="small text-danger fw-bold"><i class="fas fa-hand-holding-usd me-1"></i> Còn nợ: <span id="cust-con-lai-${ord.id_hoadon}">${newConLai.toLocaleString('vi-VN')}</span> đ</div>`;
                    }
                    const modalConLaiDisplay = document.getElementById('modal-con-lai-display-' + ord.id_hoadon);
                    if (modalConLaiDisplay) modalConLaiDisplay.innerText = newConLai.toLocaleString('vi-VN') + ' VNĐ';
                    const inputAmount = document.getElementById('input_cust_amount_' + ord.id_hoadon);
                    if (inputAmount) {
                        inputAmount.value = newConLai;
                        inputAmount.max = newConLai;
                    }
                    showCustToast(`Số dư đơn hàng #HD-${String(ord.id_hoadon).padStart(5, '0')} vừa được cập nhật: Còn nợ ${newConLai.toLocaleString('vi-VN')} đ`, 'info');
                }
            }

            if (hasChanged) {
                flashElement(row, '#ffeeba');
            }
        });
    })
    .catch(() => {
        // Im lặng nếu mạng chập chờn khi polling
    });
}

// Khởi chạy Polling tự động mỗi 2.5 giây khi đang ở tab orders
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($tab === 'orders'): ?>
        setInterval(syncCustomerOrdersRealtime, 2500);
    <?php endif; ?>
});
</script>
