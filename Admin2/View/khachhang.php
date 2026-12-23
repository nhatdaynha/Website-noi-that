<!-- QUẢN LÝ KHÁCH HÀNG & LỊCH SỬ NGƯỜI ĐÃ ĐẤU GIÁ (khachhang.php) -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Quản Lý Người Dùng & Lịch Sử Đấu Giá Khách Hàng</h4>
        <span class="text-muted small">Danh sách tài khoản thành viên, phân quyền và tra cứu chi tiết lịch sử tham gia đấu giá của từng người</span>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=daugia&tab=bidders" class="btn btn-admin-gold rounded-pill px-3">
            <i class="fas fa-history me-1"></i> Xem Lịch Sử Người Đã Đấu Giá Toàn Sàn
        </a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss rounded-3 py-2 small mb-4"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<?php if (!empty($selected_kh_history)): ?>
    <!-- KHUNG HIỂN THỊ TRỰC TIẾP LỊCH SỬ ĐẤU GIÁ CỦA KHÁCH HÀNG ĐƯỢC CHỌN -->
    <div class="admin-card mb-4 border border-warning shadow-sm">
        <div class="admin-card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="m-0 text-warning font-serif">
                    <i class="fas fa-gavel me-2"></i> Hồ Sơ Lịch Sử Đấu Giá Của: <?= htmlspecialchars($selected_kh_history['ten_khachhang']) ?> (#KH-<?= $selected_kh_history['id_khachhang'] ?>)
                </h5>
                <small class="text-light opacity-75">
                    Email: <?= htmlspecialchars($selected_kh_history['email']) ?> | SĐT: <?= htmlspecialchars($selected_kh_history['dien_thoai'] ?? 'Chưa cập nhật') ?> | Địa chỉ: <?= htmlspecialchars($selected_kh_history['dia_chi'] ?? 'Chưa cập nhật') ?>
                </small>
            </div>
            <a href="index.php?action=khachhang" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="fas fa-times me-1"></i> Đóng khung lịch sử
            </a>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã lượt</th>
                            <th>Phiên & Hiện vật đấu giá</th>
                            <th>Giá khởi điểm</th>
                            <th>Mức giá khách đặt</th>
                            <th>Giá hiện tại / Chốt</th>
                            <th>Thời gian đặt</th>
                            <th>Trạng thái phiên & Kết quả</th>
                            <th>Ghi chú</th>
                            <th class="text-center">Chi tiết phiên</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($selected_kh_bids)): ?>
                            <?php foreach ($selected_kh_bids as $b): ?>
                                <tr>
                                    <td class="fw-bold text-secondary">#BID-<?= $b['id_lichsu'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="../Content/imagetourdien/<?= htmlspecialchars($b['hinh_anh']) ?>" class="table-thumb" alt="">
                                            <div>
                                                <a href="index.php?action=daugia_detail&id=<?= $b['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                    #DG-<?= $b['id_daugia'] ?>: <?= htmlspecialchars($b['ten_sanpham']) ?>
                                                </a>
                                                <span class="badge bg-light text-dark border small"><?= htmlspecialchars($b['chat_lieu']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small"><?= number_format($b['gia_khoi_diem'], 0, ',', '.') ?> đ</td>
                                    <td class="fw-bold text-danger fs-6"><?= number_format($b['gia_dat'], 0, ',', '.') ?> đ</td>
                                    <td class="fw-bold text-dark"><?= number_format($b['gia_hien_tai'], 0, ',', '.') ?> đ</td>
                                    <td class="small text-muted"><?= date('H:i:s d/m/Y', strtotime($b['thoi_gian_dat'])) ?></td>
                                    <td>
                                        <?php if ($b['trang_thai_phien'] == 1): ?>
                                            <span class="badge bg-danger mb-1">Phiên đang diễn ra</span><br>
                                            <?php if ($b['id_nguoi_dan_dau'] == $b['id_khachhang'] && (float)$b['gia_dat'] >= (float)$b['gia_hien_tai']): ?>
                                                <span class="badge bg-success"><i class="fas fa-crown me-1"></i> Đang dẫn đầu</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Đã bị vượt giá</span>
                                            <?php endif; ?>
                                        <?php elseif ($b['trang_thai_phien'] == 2): ?>
                                            <?php if ($b['id_nguoi_thang'] == $b['id_khachhang']): ?>
                                                <span class="badge bg-success"><i class="fas fa-trophy me-1"></i> Thắng Hạng 1</span>
                                            <?php elseif (($b['id_hang_2'] ?? 0) == $b['id_khachhang']): ?>
                                                <span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Á Quân (Hạng 2)</span>
                                            <?php elseif (($b['id_hang_3'] ?? 0) == $b['id_khachhang']): ?>
                                                <span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Hạng 3</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Không trúng</span>
                                            <?php endif; ?>
                                            <?php if (($b['id_nguoi_duoc_mua'] ?? 0) == $b['id_khachhang'] && ($b['trang_thai_tt'] ?? '') !== 'paid'): ?>
                                                <div class="mt-1"><span class="badge bg-warning text-dark border border-dark"><i class="fas fa-bolt me-1"></i> Đang giữ quyền mua</span></div>
                                            <?php elseif (($b['id_nguoi_duoc_mua'] ?? 0) == $b['id_khachhang'] && ($b['trang_thai_tt'] ?? '') === 'paid'): ?>
                                                <div class="mt-1"><span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán</span></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Đã đóng / Hủy</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted"><?= htmlspecialchars($b['ghi_chu'] ?? '') ?></td>
                                    <td class="text-center">
                                        <a href="index.php?action=daugia_detail&id=<?= $b['id_daugia'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="fas fa-eye me-1"></i> Xem phiên
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    Khách hàng này chưa tham gia đặt giá ở bất kỳ phiên đấu giá nào.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">Mã KH</th>
                        <th>Họ và tên</th>
                        <th>Email đăng nhập</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th class="text-center">Đơn mua</th>
                        <th class="text-center">Lịch sử đấu giá</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th style="width: 190px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danhsach_kh)): ?>
                        <?php foreach ($danhsach_kh as $kh): ?>
                            <tr>
                                <td class="fw-bold">#KH-<?= $kh['id_khachhang'] ?></td>
                                <td><strong class="text-dark"><?= htmlspecialchars($kh['ten_khachhang']) ?></strong></td>
                                <td><?= htmlspecialchars($kh['email']) ?></td>
                                <td><?= htmlspecialchars($kh['dien_thoai'] ?? 'Chưa cập nhật') ?></td>
                                <td class="small" style="max-width: 180px;"><?= htmlspecialchars($kh['dia_chi'] ?? 'Chưa cập nhật') ?></td>
                                <td class="text-center fw-bold"><?= $kh['tong_don'] ?></td>
                                <td class="text-center">
                                    <?php if ((int)$kh['tong_luot_dau'] > 0): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3" onclick="openCustomerBidHistoryModal(<?= $kh['id_khachhang'] ?>)" title="Bấm để xem chi tiết lịch sử đấu giá của người này">
                                            <i class="fas fa-gavel me-1"></i> <?= $kh['tong_luot_dau'] ?> lượt (<?= $kh['so_phien_dau'] ?? 0 ?> phiên)
                                        </button>
                                        <?php if (!empty($kh['so_phien_thang']) && $kh['so_phien_thang'] > 0): ?>
                                            <div class="small text-success fw-bold mt-1">
                                                <i class="fas fa-trophy text-warning"></i> Thắng <?= $kh['so_phien_thang'] ?> phiên
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">0 lượt</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($kh['vai_tro'] == 1): ?>
                                        <span class="badge bg-danger"><i class="fas fa-user-shield me-1"></i> Quản trị</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Khách hàng</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($kh['trang_thai'] == 1): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Bị khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <!-- Nút xem lịch sử đấu giá của người dùng -->
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="Xem lịch sử đấu giá của khách hàng này" onclick="openCustomerBidHistoryModal(<?= $kh['id_khachhang'] ?>)">
                                            <i class="fas fa-gavel"></i>
                                        </button>
                                        <a href="index.php?action=khachhang&view_history_id=<?= $kh['id_khachhang'] ?>" class="btn btn-sm btn-outline-dark" title="Mở bảng lịch sử đấu giá trên trang">
                                            <i class="fas fa-list-alt"></i>
                                        </a>

                                        <?php if ($kh['vai_tro'] != 1): ?>
                                            <a href="index.php?action=khachhang&act=toggle_role&id=<?= $kh['id_khachhang'] ?>&vt=1" class="btn btn-sm btn-outline-info" title="Cấp quyền Quản trị viên (Admin)" onclick="return confirm('Cấp quyền Quản trị viên (Admin) cho tài khoản này?')">
                                                <i class="fas fa-user-shield"></i>
                                            </a>
                                            <?php if ($kh['trang_thai'] == 1): ?>
                                                <a href="index.php?action=khachhang&act=toggle_status&id=<?= $kh['id_khachhang'] ?>&st=0" class="btn btn-sm btn-outline-warning" title="Khóa tài khoản" onclick="return confirm('Bạn có chắc chắn muốn khóa tài khoản này?')">
                                                    <i class="fas fa-lock"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="index.php?action=khachhang&act=toggle_status&id=<?= $kh['id_khachhang'] ?>&st=1" class="btn btn-sm btn-outline-success" title="Mở khóa tài khoản">
                                                    <i class="fas fa-unlock"></i>
                                                </a>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa tài khoản" onclick="confirmDelete('index.php?action=khachhang&act=delete&id=<?= $kh['id_khachhang'] ?>')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        <?php else: ?>
                                            <?php if ($kh['id_khachhang'] != ($_SESSION['admin_id'] ?? 0)): ?>
                                                <a href="index.php?action=khachhang&act=toggle_role&id=<?= $kh['id_khachhang'] ?>&vt=0" class="btn btn-sm btn-outline-secondary" title="Chuyển về tài khoản Khách hàng" onclick="return confirm('Chuyển tài khoản này về quyền Khách hàng?')">
                                                    <i class="fas fa-user"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-center py-4 text-muted">Chưa có người dùng nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL XEM CHI TIẾT LỊCH SỬ ĐẤU GIÁ CỦA KHÁCH HÀNG (AJAX) -->
<div class="modal fade" id="modalCustomerBidHistory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-dark text-white border-0 rounded-top-4">
                <div>
                    <h5 class="modal-title font-serif text-warning m-0" id="modalBidHistoryTitle">
                        <i class="fas fa-gavel me-2"></i> Lịch Sử Đấu Giá Của Thành Viên
                    </h5>
                    <small class="text-light opacity-75" id="modalBidHistorySubtitle">Đang tải thông tin...</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modalBidHistoryBody">
                <div class="text-center py-5">
                    <i class="fas fa-spinner fa-spin fa-2x text-warning mb-2"></i>
                    <p class="text-muted m-0">Đang truy xuất lịch sử đặt giá từ hệ thống...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function openCustomerBidHistoryModal(customerId) {
    const modalEl = document.getElementById('modalCustomerBidHistory');
    const titleEl = document.getElementById('modalBidHistoryTitle');
    const subEl = document.getElementById('modalBidHistorySubtitle');
    const bodyEl = document.getElementById('modalBidHistoryBody');

    const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    bodyEl.innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-spinner fa-spin fa-2x text-warning mb-2"></i>
            <p class="text-muted m-0">Đang tải lịch sử đấu giá của khách hàng #KH-${customerId}...</p>
        </div>
    `;
    bsModal.show();

    fetch('index.php?action=khachhang&act=api_bid_history&id=' + customerId)
        .then(r => r.json())
        .then(data => {
            if (!data || !data.status) {
                bodyEl.innerHTML = `<div class="alert alert-danger">${data.message || 'Không thể tải dữ liệu'}</div>`;
                return;
            }

            const kh = data.customer;
            const bids = data.bids || [];

            titleEl.innerHTML = `<i class="fas fa-gavel me-2"></i> Lịch Sử Đấu Giá: ${kh.ten_khachhang} (#KH-${kh.id_khachhang})`;
            subEl.innerHTML = `Email: ${kh.email} | SĐT: ${kh.dien_thoai || 'Chưa cập nhật'} | Tổng số lượt trả giá: <b>${bids.length} lượt</b>`;

            if (bids.length === 0) {
                bodyEl.innerHTML = `
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-gavel fa-3x mb-3 text-secondary opacity-50"></i>
                        <h6>Khách hàng <b>${kh.ten_khachhang}</b> chưa tham gia trả giá ở phiên nào.</h6>
                    </div>
                `;
                return;
            }

            let rowsHtml = '';
            bids.forEach((b, idx) => {
                let statusBadge = '';
                const stt = parseInt(b.trang_thai_phien);
                const khId = parseInt(b.id_khachhang);

                if (stt === 1) {
                    statusBadge += '<span class="badge bg-danger mb-1">Đang mở sàn</span><br>';
                    if (parseInt(b.id_nguoi_dan_dau) === khId && parseFloat(b.gia_dat) >= parseFloat(b.gia_hien_tai)) {
                        statusBadge += '<span class="badge bg-success"><i class="fas fa-crown me-1"></i> Đang dẫn đầu</span>';
                    } else {
                        statusBadge += '<span class="badge bg-secondary">Đã bị vượt giá</span>';
                    }
                } else if (stt === 2) {
                    if (parseInt(b.id_nguoi_thang) === khId) {
                        statusBadge += '<span class="badge bg-success"><i class="fas fa-trophy me-1"></i> Thắng Hạng 1</span>';
                    } else if (parseInt(b.id_hang_2 || 0) === khId) {
                        statusBadge += '<span class="badge bg-info text-dark"><i class="fas fa-medal me-1"></i> Á Quân (Hạng 2)</span>';
                    } else if (parseInt(b.id_hang_3 || 0) === khId) {
                        statusBadge += '<span class="badge bg-warning text-dark"><i class="fas fa-award me-1"></i> Hạng 3</span>';
                    } else {
                        statusBadge += '<span class="badge bg-secondary">Không trúng</span>';
                    }

                    if (parseInt(b.id_nguoi_duoc_mua || 0) === khId) {
                        if (b.trang_thai_tt === 'paid') {
                            statusBadge += '<div class="mt-1"><span class="badge bg-success-subtle text-success border"><i class="fas fa-check-double me-1"></i> Đã thanh toán</span></div>';
                        } else {
                            statusBadge += '<div class="mt-1"><span class="badge bg-warning text-dark border border-dark"><i class="fas fa-bolt me-1"></i> Đang giữ quyền mua</span></div>';
                        }
                    }
                } else {
                    statusBadge = '<span class="badge bg-secondary">Đã đóng / Hủy</span>';
                }

                rowsHtml += `
                    <tr>
                        <td class="fw-bold">${idx + 1}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="../Content/imagetourdien/${b.hinh_anh}" class="table-thumb" alt="">
                                <div>
                                    <a href="index.php?action=daugia_detail&id=${b.id_daugia}" class="fw-bold text-dark text-decoration-none d-block">
                                        #DG-${b.id_daugia}: ${b.ten_sanpham}
                                    </a>
                                    <span class="badge bg-light text-dark border small">${b.chat_lieu || ''}</span>
                                </div>
                            </div>
                        </td>
                        <td class="small">${parseFloat(b.gia_khoi_diem || 0).toLocaleString('vi-VN')} đ</td>
                        <td class="fw-bold text-danger fs-6">${parseFloat(b.gia_dat || 0).toLocaleString('vi-VN')} đ</td>
                        <td class="fw-bold text-dark">${parseFloat(b.gia_hien_tai || 0).toLocaleString('vi-VN')} đ</td>
                        <td class="small text-muted">${b.thoi_gian_dat}</td>
                        <td>${statusBadge}</td>
                        <td class="small text-muted">${b.ghi_chu || ''}</td>
                        <td class="text-center">
                            <a href="index.php?action=daugia_detail&id=${b.id_daugia}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fas fa-eye me-1"></i> Phiên
                            </a>
                        </td>
                    </tr>
                `;
            });

            bodyEl.innerHTML = `
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Phiên & Hiện vật đấu giá</th>
                                <th>Giá khởi điểm</th>
                                <th>Giá khách đã đặt</th>
                                <th>Giá cao nhất phiên</th>
                                <th>Thời gian đặt</th>
                                <th>Trạng thái & Hạng</th>
                                <th>Ghi chú</th>
                                <th class="text-center">Xem phiên</th>
                            </tr>
                        </thead>
                        <tbody>${rowsHtml}</tbody>
                    </table>
                </div>
            `;
        })
        .catch(err => {
            console.error(err);
            bodyEl.innerHTML = `<div class="alert alert-danger">Lỗi kết nối máy chủ khi tải lịch sử đấu giá!</div>`;
        });
}
</script>
