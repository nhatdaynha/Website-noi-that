<!-- CHI TIẾT PHIÊN ĐẤU GIÁ, BẢNG XẾP HẠNG TOP 3 & LỊCH SỬ BID (daugia_detail.php) -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Lịch Sử Trả Giá & Điều Phối Phiên #DG-<?= $phien['id_daugia'] ?></h4>
        <span class="text-muted small"><?= htmlspecialchars($phien['ten_sanpham']) ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=daugia&tab=bidders" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="fas fa-users me-1"></i> Danh sách người đã đấu giá
        </a>
        <a href="index.php?action=daugia" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách phiên
        </a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss rounded-3 py-2 small mb-4"><i class="fas fa-check-circle me-1"></i> <?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
    <div class="alert alert-danger alert-auto-dismiss rounded-3 py-2 small mb-4"><i class="fas fa-exclamation-triangle me-1"></i> <?= htmlspecialchars($_GET['err']) ?></div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #ffffff;">
            <div class="text-center mb-3">
                <img src="../Content/imagetourdien/<?= htmlspecialchars($phien['hinh_anh']) ?>" class="rounded-3 img-fluid mb-3" style="max-height: 200px; width: 100%; object-fit: cover;" alt="">
                <h5 class="font-serif text-dark mb-1"><?= htmlspecialchars($phien['ten_sanpham']) ?></h5>
                <span class="badge bg-light text-dark border"><?= htmlspecialchars($phien['chat_lieu']) ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Giá khởi điểm (Giá gốc):</span>
                <span class="fw-bold"><?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Bước giá:</span>
                <span class="text-warning fw-bold">+<?= number_format($phien['buoc_gia'], 0, ',', '.') ?> đ</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Giá cao nhất hiện tại:</span>
                <span class="text-danger fw-bold fs-5"><?= number_format($phien['gia_hien_tai'], 0, ',', '.') ?> đ</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted small">Người dẫn đầu / Thắng:</span>
                <span class="badge bg-success"><?= htmlspecialchars($phien['ten_nguoi_thang'] ?? ($phien['top3_bidders'][0]['ten_khachhang'] ?? 'Chưa xác định')) ?></span>
            </div>

            <?php if ($phien['trang_thai'] == 1): ?>
                <div class="mb-3">
                    <a href="index.php?action=daugia&act=end_early&id=<?= $phien['id_daugia'] ?>&return_to=detail" 
                       class="btn btn-warning w-100 fw-bold text-dark rounded-pill"
                       onclick="return confirm('Bạn muốn KẾT THÚC SỚM phiên đấu giá này ngay bây giờ và chốt Top 3 người trả giá cao nhất?')">
                        <i class="fas fa-stop-circle me-1"></i> Kết Thúc Sớm & Chốt Top 3
                    </a>
                </div>
            <?php endif; ?>

            <!-- Form đổi trạng thái nhanh -->
            <form action="index.php?action=daugia&act=change_status" method="POST">
                <input type="hidden" name="id_daugia" value="<?= $phien['id_daugia'] ?>">
                <label class="form-label small fw-bold">Cập nhật trạng thái phiên:</label>
                <div class="input-group">
                    <select name="trang_thai" class="form-select form-select-sm">
                        <option value="0" <?= ($phien['trang_thai'] == 0) ? 'selected' : '' ?>>Sắp diễn ra</option>
                        <option value="1" <?= ($phien['trang_thai'] == 1) ? 'selected' : '' ?>>Đang diễn ra</option>
                        <option value="2" <?= ($phien['trang_thai'] == 2) ? 'selected' : '' ?>>Đã kết thúc thành công</option>
                        <option value="3" <?= ($phien['trang_thai'] == 3) ? 'selected' : '' ?>>Hủy phiên đấu giá</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-admin-gold">Lưu</button>
                </div>
            </form>
        </div>

        <!-- KHUNG ĐIỀU PHỐI QUYỀN THANH TOÁN TOP 3 (24H -> 12H -> 6H) -->
        <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #fdfaf5; border: 1.5px solid #dfb158 !important;">
            <h6 class="font-serif fw-bold text-dark mb-3">
                <i class="fas fa-exchange-alt text-warning me-1"></i> Điều Phối Quyền Mua (24h → 12h → 6h)
            </h6>

            <?php if (($phien['trang_thai_tt'] ?? '') === 'paid'): ?>
                <div class="alert alert-success py-2 small mb-0">
                    <i class="fas fa-check-double me-1"></i> <strong>Phiên này đã được thanh toán hoàn tất!</strong><br>
                    Người mua: <strong><?= htmlspecialchars($phien['ten_nguoi_duoc_mua'] ?? $phien['ten_nguoi_thang']) ?></strong>
                </div>
            <?php else: ?>
                <div class="p-3 rounded-3 bg-white border mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Người giữ quyền mua:</span>
                        <strong class="text-primary"><?= htmlspecialchars($phien['ten_nguoi_duoc_mua'] ?? 'Chưa kích hoạt') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Hạng ưu tiên:</span>
                        <span class="badge bg-warning text-dark">
                            <?php
                                $loai = $phien['loai_nguoi_mua'] ?? 'none';
                                if ($loai === 'winner') echo 'Hạng 1 (Người thắng - 24h)';
                                elseif ($loai === 'runner_up') echo 'Hạng 2 (Á quân - 12h Giá gốc)';
                                elseif ($loai === 'third_place') echo 'Hạng 3 (6h Giá gốc)';
                                else echo 'Chưa gán';
                            ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Mức giá được mua:</span>
                        <strong class="text-danger fs-6"><?= number_format($phien['gia_duoc_mua'] ?: $phien['gia_hien_tai'], 0, ',', '.') ?> đ</strong>
                    </div>
                    <?php if (!empty($phien['han_thanh_toan'])): ?>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Hạn thanh toán:</span>
                            <strong class="text-dark"><?= date('H:i:s d/m/Y', strtotime($phien['han_thanh_toan'])) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

                <?php $top3 = $phien['top3_bidders'] ?? []; ?>
                <div class="d-grid gap-2 mb-3">
                    <?php if (!empty($top3[1])): ?>
                        <a href="index.php?action=daugia&act=pass_runner_up&id=<?= $phien['id_daugia'] ?>&return_to=detail" 
                           class="btn btn-sm btn-info text-dark fw-bold"
                           onclick="return confirm('Chuyển quyền mua cho Hạng 2 (<?= htmlspecialchars($top3[1]['ten_khachhang']) ?>) với GIÁ GỐC KHỞI ĐIỂM <?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ trong 12 giờ?')">
                            <i class="fas fa-medal me-1"></i> Chuyển Hạng 2: <?= htmlspecialchars($top3[1]['ten_khachhang']) ?> (12h - Giá gốc)
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($top3[2])): ?>
                        <a href="index.php?action=daugia&act=pass_third_place&id=<?= $phien['id_daugia'] ?>&return_to=detail" 
                           class="btn btn-sm btn-warning text-dark fw-bold"
                           onclick="return confirm('Chuyển quyền mua cho Hạng 3 (<?= htmlspecialchars($top3[2]['ten_khachhang']) ?>) với GIÁ GỐC KHỞI ĐIỂM <?= number_format($phien['gia_khoi_diem'], 0, ',', '.') ?> đ trong 6 giờ?')">
                            <i class="fas fa-award me-1"></i> Chuyển Hạng 3: <?= htmlspecialchars($top3[2]['ten_khachhang']) ?> (6h - Giá gốc)
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($top3[0])): ?>
                        <a href="index.php?action=daugia&act=restore_winner&id=<?= $phien['id_daugia'] ?>&return_to=detail" 
                           class="btn btn-sm btn-outline-success fw-bold"
                           onclick="return confirm('Khôi phục quyền mua cho Người thắng Hạng 1 (<?= htmlspecialchars($top3[0]['ten_khachhang']) ?>) với giá thắng <?= number_format($top3[0]['max_gia'], 0, ',', '.') ?> đ trong 24 giờ?')">
                            <i class="fas fa-undo me-1"></i> Khôi phục Hạng 1: <?= htmlspecialchars($top3[0]['ten_khachhang']) ?> (24h)
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Gia hạn thời gian thanh toán -->
                <form action="index.php?action=daugia&act=extend_deadline" method="POST" class="border-top pt-2">
                    <input type="hidden" name="id_daugia" value="<?= $phien['id_daugia'] ?>">
                    <input type="hidden" name="return_to" value="detail">
                    <label class="form-label small fw-bold text-muted mb-1">Gia hạn thời gian thanh toán:</label>
                    <div class="input-group input-group-sm">
                        <select name="hours" class="form-select">
                            <option value="6">+6 giờ tính từ hiện tại</option>
                            <option value="12">+12 giờ tính từ hiện tại</option>
                            <option value="24" selected>+24 giờ tính từ hiện tại</option>
                            <option value="48">+48 giờ tính từ hiện tại</option>
                        </select>
                        <button type="submit" class="btn btn-dark text-warning fw-bold">Cập nhật hạn</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- BẢNG XẾP HẠNG TOP 3 NGƯỜI ĐẤU GIÁ CAO NHẤT TRONG PHIÊN -->
        <?php $top3 = $phien['top3_bidders'] ?? []; ?>
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fas fa-trophy text-warning me-2"></i> Bảng Xếp Hạng Top 3 Người Đấu Giá Cao Nhất Phiên</h5>
                <span class="badge bg-dark text-warning">Quy chế: 24h (Hạng 1) → 12h Giá gốc (Hạng 2) → 6h Giá gốc (Hạng 3)</span>
            </div>
            <div class="admin-card-body">
                <?php if (!empty($top3)): ?>
                    <div class="row g-3">
                        <?php
                        $rankLabels = [
                            0 => ['title' => 'HẠNG 1 (QUÁN QUÂN)', 'badge' => 'bg-success', 'icon' => 'fa-crown', 'rule' => 'Mua theo Giá Thắng Đấu Giá - Hạn 24 giờ', 'price' => $top3[0]['max_gia'] ?? 0],
                            1 => ['title' => 'HẠNG 2 (Á QUÂN)', 'badge' => 'bg-info text-dark', 'icon' => 'fa-medal', 'rule' => 'Ưu đãi mua theo GIÁ GỐC KHỞI ĐIỂM - Hạn 12 giờ', 'price' => $phien['gia_khoi_diem']],
                            2 => ['title' => 'HẠNG 3 (QUÝ QUÂN)', 'badge' => 'bg-warning text-dark', 'icon' => 'fa-award', 'rule' => 'Ưu đãi mua theo GIÁ GỐC KHỞI ĐIỂM - Hạn 6 giờ', 'price' => $phien['gia_khoi_diem']]
                        ];
                        foreach ($top3 as $idx => $b):
                            $rk = $rankLabels[$idx];
                            $isCurrentClaimant = ((int)($phien['id_nguoi_duoc_mua'] ?? 0) === (int)$b['id_khachhang']);
                        ?>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 h-100 border <?= $isCurrentClaimant ? 'border-warning border-2 bg-warning-subtle' : 'bg-light' ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge <?= $rk['badge'] ?>"><i class="fas <?= $rk['icon'] ?> me-1"></i> <?= $rk['title'] ?></span>
                                        <?php if ($isCurrentClaimant): ?>
                                            <span class="badge bg-danger"><i class="fas fa-bolt"></i> Đang giữ quyền</span>
                                        <?php endif; ?>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($b['ten_khachhang']) ?></h6>
                                    <div class="small text-muted mb-1"><i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($b['email']) ?></div>
                                    <div class="small text-muted mb-2"><i class="fas fa-phone me-1"></i> <?= htmlspecialchars($b['dien_thoai'] ?? 'Chưa cập nhật') ?></div>
                                    <div class="small border-top pt-2">
                                        <div>Giá trả cao nhất: <strong class="text-danger"><?= number_format($b['max_gia'], 0, ',', '.') ?> đ</strong></div>
                                        <div>Số lượt đặt trong phiên: <strong><?= $b['so_luot_bid'] ?> lượt</strong></div>
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;"><?= $rk['rule'] ?> (<strong><?= number_format($rk['price'], 0, ',', '.') ?> đ</strong>)</div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top">
                                        <a href="index.php?action=daugia&tab=all_bids&id_khachhang=<?= $b['id_khachhang'] ?>" class="btn btn-sm btn-outline-dark w-100 rounded-pill">
                                            <i class="fas fa-history me-1"></i> Xem lịch sử đấu giá người này
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">Chưa có người tham gia trả giá trong phiên này.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- DANH SÁCH TẤT CẢ CÁC LƯỢT TRẢ GIÁ (BID LOG) -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-list-ol text-warning me-2"></i> Danh Sách Tất Cả Các Lượt Trả Giá Trong Phiên (Bid Log)</h5>
                <span class="badge bg-primary"><?= count($lichsu) ?> lượt đấu</span>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Khách hàng đấu giá</th>
                                <th>Email / Số điện thoại</th>
                                <th>Mức giá đặt</th>
                                <th>Thời gian gửi giá</th>
                                <th>Ghi chú</th>
                                <th class="text-center">Lịch sử KH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($lichsu)): ?>
                                <?php $i = 1; foreach ($lichsu as $bid): ?>
                                    <tr class="<?= ($i == 1) ? 'table-warning' : '' ?>">
                                        <td class="fw-bold"><?= $i ?></td>
                                        <td>
                                            <?php if ($i == 1): ?>
                                                <i class="fas fa-crown text-warning me-1"></i>
                                            <?php endif; ?>
                                            <strong><?= htmlspecialchars($bid['ten_khachhang']) ?></strong>
                                            <small class="text-muted d-block">#KH-<?= $bid['id_khachhang'] ?></small>
                                        </td>
                                        <td class="small">
                                            <?= htmlspecialchars($bid['email']) ?><br>
                                            <span class="text-muted"><?= htmlspecialchars($bid['dien_thoai'] ?? '') ?></span>
                                        </td>
                                        <td class="fw-bold text-danger"><?= number_format($bid['gia_dat'], 0, ',', '.') ?> đ</td>
                                        <td class="small text-muted"><?= date('H:i:s d/m/Y', strtotime($bid['thoi_gian_dat'])) ?></td>
                                        <td class="small"><?= htmlspecialchars($bid['ghi_chu'] ?? '') ?></td>
                                        <td class="text-center">
                                            <a href="index.php?action=daugia&tab=all_bids&id_khachhang=<?= $bid['id_khachhang'] ?>" class="btn btn-sm btn-outline-dark rounded-pill px-2" title="Xem toàn bộ lịch sử đấu giá của khách hàng này">
                                                <i class="fas fa-history me-1"></i> Lịch sử
                                            </a>
                                        </td>
                                    </tr>
                                <?php $i++; endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">Chưa có lượt đặt giá nào cho phiên này</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
