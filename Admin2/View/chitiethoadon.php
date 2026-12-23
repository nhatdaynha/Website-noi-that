<!-- CHI TIẾT ĐƠN HÀNG (chitiethoadon.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Chi Tiết Đơn Hàng #HD-<?= str_pad($hd['id_hoadon'], 5, '0', STR_PAD_LEFT) ?></h4>
        <span class="text-muted small">Thời gian đặt: <?= date('d/m/Y H:i:s', strtotime($hd['ngay_dat'])) ?></span>
    </div>
    <a href="index.php?action=hoadon" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách đơn
    </a>
</div>

<div class="row g-4 mb-4">
    <!-- CỘT THÔNG TIN GIAO NHẬN -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4" style="background: #ffffff;">
            <h5 class="font-serif text-dark mb-3"><i class="fas fa-user text-warning me-2"></i> Thông Tin Giao Nhận</h5>
            
            <table class="table table-sm table-borderless mb-0">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 35%;">Khách hàng:</td>
                        <td class="fw-bold"><?= htmlspecialchars($hd['ten_nguoi_nhan']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Điện thoại:</td>
                        <td class="fw-bold text-danger"><?= htmlspecialchars($hd['dien_thoai_nhan']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Địa chỉ nhận:</td>
                        <td><?= htmlspecialchars($hd['dia_chi_nhan']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted align-top">Lịch sử thu & Ghi chú:</td>
                        <td id="detail-notes-td">
                            <?php 
                            $note = $hd['ghi_chu'] ?? 'Không có';
                            preg_match_all('/\[(.*?)\]/', $note, $matches);
                            if (!empty($matches[1])):
                                foreach ($matches[1] as $entry): ?>
                                    <div class="small p-1 px-2 rounded mb-1 border" style="background: #faf7f2; font-size: 0.78rem;">
                                        <i class="fas fa-history me-1 text-warning"></i> <?= htmlspecialchars($entry) ?>
                                    </div>
                                <?php endforeach;
                                $clean_note = trim(preg_replace('/\[(.*?)\]/', '', $note));
                                if (!empty($clean_note)): ?>
                                    <small class="text-muted fst-italic d-block mt-1"><?= htmlspecialchars($clean_note) ?></small>
                                <?php endif;
                            else: ?>
                                <span class="text-muted fst-italic"><?= htmlspecialchars($note) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Thanh toán:</td>
                        <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($hd['phuong_thuc_tt']) ?></span></td>
                    </tr>
                    <?php if (isset($hd['tien_coc']) && (float)$hd['tien_coc'] > 0 && (float)$hd['tien_coc'] < (float)$hd['tong_tien']): ?>
                    <tr>
                        <td class="text-muted">Tiền đặt cọc:</td>
                        <td><span class="badge bg-warning text-dark fw-bold"><?= number_format($hd['tien_coc'], 0, ',', '.') ?> đ</span></td>
                    </tr>
                    <tr id="detail-tr-cod">
                        <td class="text-muted">Còn lại thu COD:</td>
                        <td><span class="badge bg-danger fw-bold" id="detail-con-lai-badge"><?= number_format($hd['con_lai'], 0, ',', '.') ?> đ</span></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="text-muted">Loại đơn:</td>
                        <td>
                            <?php if ($hd['loai_don'] == 1): ?>
                                <span class="badge bg-danger">Trúng Đấu Giá</span>
                            <?php else: ?>
                                <span class="badge bg-info">Đơn Mua Thường</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <hr>

            <div id="detail-financial-box">
                <?php if (isset($hd['con_lai']) && (float)$hd['con_lai'] > 0): ?>
                    <div class="p-3 rounded-4 mb-3" style="background: #fff8f8; border: 1.5px solid #f5c2c7;" id="detail-collect-container">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small text-muted">Đã thanh toán lũy kế:</span>
                            <strong class="text-success" id="detail-da-thu-text"><?= number_format($hd['da_thanh_toan'] ?? $hd['tien_coc'], 0, ',', '.') ?> đ</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-danger"><i class="fas fa-exclamation-circle me-1"></i> Số tiền nợ còn lại:</span>
                            <span class="fs-5 fw-bold text-danger" id="detail-con-lai-text"><?= number_format($hd['con_lai'], 0, ',', '.') ?> đ</span>
                        </div>

                        <form id="formDetailThuTien" onsubmit="submitDetailThuTien(event)" class="mt-3 pt-2 border-top">
                            <input type="hidden" name="id_hoadon" value="<?= $hd['id_hoadon'] ?>">
                            <label class="form-label small fw-bold mb-1">Thu tiền đợt này (Thu lẻ tẻ hoặc tất toán):</label>
                            <div class="input-group input-group-sm mb-2">
                                <input type="number" name="so_tien_thu" id="detail-input-thu" class="form-control fw-bold text-primary" value="<?= (int)$hd['con_lai'] ?>" max="<?= (int)$hd['con_lai'] ?>" min="1" step="any" required>
                                <span class="input-group-text">VNĐ</span>
                            </div>
                            <div class="mb-2">
                                <select name="phuong_thuc" class="form-select form-select-sm">
                                    <option value="Chuyển khoản MB Bank">Chuyển khoản MB Bank</option>
                                    <option value="Tiền mặt (Tài xế xe tải thu COD)">Tiền mặt (Tài xế xe tải thu COD)</option>
                                    <option value="Tiền mặt tại showroom">Tiền mặt tại showroom</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="ghi_chu_dot" id="detail-input-ghichu" class="form-control form-control-sm" placeholder="Ghi chú đợt thu (VD: Khách trả đợt 2, thu nốt khi giao...)">
                            </div>
                            <button type="submit" id="detail-btn-submit-thu" class="btn btn-success btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> Xác Nhận Thu Số Tiền Này
                            </button>
                        </form>
                    </div>
                <?php elseif (isset($hd['tien_coc']) && (float)$hd['tien_coc'] > 0): ?>
                    <div class="p-3 rounded-3 mb-3 text-center" style="background: #d1e7dd; border: 1px solid #badbcc;">
                        <div class="small text-success fw-bold"><i class="fas fa-check-double me-1"></i> Đơn hàng đã tất toán đủ 100% (Không còn nợ)</div>
                        <div class="small text-muted mt-1">Tổng đã thu: <strong id="detail-da-thu-full"><?= number_format($hd['tong_tien'], 0, ',', '.') ?> đ</strong></div>
                    </div>
                <?php endif; ?>
            </div>

            <form id="formDetailChangeStatus" onsubmit="submitDetailChangeStatus(event)">
                <input type="hidden" name="id_hoadon" value="<?= $hd['id_hoadon'] ?>">
                <label class="form-label small fw-bold">Cập nhật tiến trình đơn hàng:</label>
                <div class="input-group">
                    <select name="trang_thai" id="detail-status-select" class="form-select form-select-sm">
                        <option value="0" <?= ($hd['trang_thai'] == 0) ? 'selected' : '' ?>>Chờ xác nhận</option>
                        <option value="1" <?= ($hd['trang_thai'] == 1) ? 'selected' : '' ?>>Đã xác nhận (Xuất kho)</option>
                        <option value="2" <?= ($hd['trang_thai'] == 2) ? 'selected' : '' ?>>Đang giao hàng xe tải</option>
                        <option value="3" <?= ($hd['trang_thai'] == 3) ? 'selected' : '' ?>>Hoàn thành (Đã nhận)</option>
                        <option value="4" <?= ($hd['trang_thai'] == 4) ? 'selected' : '' ?>>Đã hủy đơn hàng</option>
                    </select>
                    <button type="submit" id="detail-btn-status-submit" class="btn btn-sm btn-admin-gold">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CỘT DANH SÁCH MÓN ĐỒ -->
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-boxes text-warning me-2"></i> Danh Sách Hiện Vật Trong Đơn</h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Tên hiện vật</th>
                                <th>Chất liệu</th>
                                <th>Đơn giá</th>
                                <th class="text-center">Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($chitiet as $item): ?>
                                <tr>
                                    <td>
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" class="table-thumb" alt="">
                                    </td>
                                    <td><strong class="text-dark"><?= htmlspecialchars($item['ten_sanpham']) ?></strong></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($item['chat_lieu']) ?></span></td>
                                    <td><?= number_format($item['don_gia'], 0, ',', '.') ?> đ</td>
                                    <td class="text-center fw-bold"><?= $item['so_luong'] ?></td>
                                    <td class="fw-bold text-danger"><?= number_format($item['thanh_tien'], 0, ',', '.') ?> đ</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="5" class="text-end fw-bold">Tổng giá trị đơn hàng:</td>
                                <td class="fw-bold fs-5 text-dark"><?= number_format($hd['tong_tien'], 0, ',', '.') ?> đ</td>
                            </tr>
                            <?php if (isset($hd['tien_coc']) && (float)$hd['tien_coc'] > 0): ?>
                                <tr class="table-warning">
                                    <td colspan="5" class="text-end fw-bold text-dark">Tổng tiền đã thu lũy kế:</td>
                                    <td class="fw-bold fs-6 text-success" id="detail-table-da-thu"><?= number_format($hd['da_thanh_toan'] ?? $hd['tien_coc'], 0, ',', '.') ?> đ</td>
                                </tr>
                                <tr id="detail-table-debt-row" style="<?= ((float)$hd['con_lai'] <= 0) ? 'display: none;' : '' ?>">
                                    <td colspan="5" class="text-end fw-bold text-danger">Số tiền còn nợ lại (Cần thu tiếp):</td>
                                    <td class="fw-bold fs-5 text-danger" id="detail-table-con-lai"><?= number_format($hd['con_lai'], 0, ',', '.') ?> đ</td>
                                </tr>
                                <tr id="detail-table-settled-row" class="table-success" style="<?= ((float)$hd['con_lai'] > 0) ? 'display: none;' : '' ?>">
                                    <td colspan="5" class="text-end fw-bold text-success"><i class="fas fa-check-circle me-1"></i> Trạng thái thanh toán:</td>
                                    <td class="fw-bold fs-6 text-success">ĐÃ TẤT TOÁN ĐỦ 100%</td>
                                </tr>
                            <?php endif; ?>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT AJAX VÀ REAL-TIME SYNC CHO TRANG CHI TIẾT ĐƠN HÀNG -->
<script>
let currentDetailConLai = <?= (float)($hd['con_lai'] ?? 0) ?>;
let currentDetailDaTt = <?= (float)($hd['da_thanh_toan'] ?? $hd['tien_coc'] ?? 0) ?>;
let currentDetailStatus = <?= (int)($hd['trang_thai'] ?? 0) ?>;
let currentDetailGhiChu = <?= json_encode($hd['ghi_chu'] ?? '') ?>;

// Toast thông báo cho trang chi tiết
function showDetailToast(message, type = 'success') {
    let container = document.getElementById('detailToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'detailToastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }

    const toastId = 'toast_det_' + Date.now();
    let bgClass = (type === 'success') ? 'bg-success' : ((type === 'info') ? 'bg-primary' : 'bg-danger');
    let icon = (type === 'success') ? '<i class="bi bi-check-circle-fill me-2"></i>' : '<i class="bi bi-info-circle-fill me-2"></i>';

    const html = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    ${icon} <div>${message}</div>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    const toastEl = document.getElementById(toastId);
    const bsToast = new bootstrap.Toast(toastEl, { delay: 4500 });
    bsToast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Render lại danh sách log ghi chú thu tiền
function renderDetailNotes(noteText) {
    const container = document.getElementById('detail-notes-td');
    if (!container || !noteText) return;

    const regex = /\[(.*?)\]/g;
    let match;
    let entries = [];
    while ((match = regex.exec(noteText)) !== null) {
        entries.push(match[1]);
    }

    let clean = noteText.replace(/\[(.*?)\]/g, '').trim();
    let out = '';
    if (entries.length > 0) {
        entries.forEach(e => {
            out += `<div class="small p-1 px-2 rounded mb-1 border" style="background: #faf7f2; font-size: 0.78rem;">
                        <i class="fas fa-history me-1 text-warning"></i> ${e}
                    </div>`;
        });
        if (clean) {
            out += `<small class="text-muted fst-italic d-block mt-1">${clean}</small>`;
        }
    } else {
        out = `<span class="text-muted fst-italic">${noteText}</span>`;
    }
    container.innerHTML = out;
}

// 1. ADMIN CẬP NHẬT TIẾN TRÌNH ĐƠN HÀNG (AJAX KHÔNG RELOAD)
function submitDetailChangeStatus(e) {
    e.preventDefault();
    const sel = document.getElementById('detail-status-select');
    const btn = document.getElementById('detail-btn-status-submit');
    if (!sel) return;

    const fd = new FormData();
    fd.append('id_hoadon', <?= (int)$hd['id_hoadon'] ?>);
    fd.append('trang_thai', sel.value);

    btn.disabled = true;
    fetch('index.php?action=hoadon&act=api_update_status', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        if (data.status) {
            currentDetailStatus = parseInt(sel.value);
            showDetailToast(data.message, 'success');
        } else {
            showDetailToast(data.message || 'Cập nhật thất bại!', 'danger');
        }
    })
    .catch(() => {
        btn.disabled = false;
        showDetailToast('Lỗi kết nối máy chủ!', 'danger');
    });
}

// 2. ADMIN THU TIỀN ĐỢT TRÊN TRANG CHI TIẾT (AJAX KHÔNG RELOAD)
function submitDetailThuTien(e) {
    e.preventDefault();
    const form = document.getElementById('formDetailThuTien');
    const btn = document.getElementById('detail-btn-submit-thu');
    if (!form) return;

    const fd = new FormData(form);
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang lưu...';

    fetch('index.php?action=hoadon&act=api_collect_installment', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác Nhận Thu Số Tiền Này';

        if (data.status && data.order) {
            showDetailToast(data.message, 'success');
            updateDetailOrderUI(data.order);
        } else {
            showDetailToast(data.message || 'Thu tiền thất bại!', 'danger');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác Nhận Thu Số Tiền Này';
        showDetailToast('Lỗi kết nối máy chủ!', 'danger');
    });
}

// Cập nhật DOM của trang chi tiết khi có dữ liệu mới
function updateDetailOrderUI(ord) {
    const conLai = parseFloat(ord.con_lai || 0);
    const daTt = parseFloat(ord.da_thanh_toan || ord.tien_coc || 0);
    currentDetailConLai = conLai;
    currentDetailDaTt = daTt;
    currentDetailGhiChu = ord.ghi_chu || '';

    // Cập nhật text số tiền đã thu
    const daThuText = document.getElementById('detail-da-thu-text');
    if (daThuText) daThuText.innerText = daTt.toLocaleString('vi-VN') + ' đ';

    const tableDaThu = document.getElementById('detail-table-da-thu');
    if (tableDaThu) tableDaThu.innerText = daTt.toLocaleString('vi-VN') + ' đ';

    // Cập nhật nợ COD badge và số tiền nợ
    const conLaiBadge = document.getElementById('detail-con-lai-badge');
    if (conLaiBadge) conLaiBadge.innerText = conLai.toLocaleString('vi-VN') + ' đ';

    const conLaiText = document.getElementById('detail-con-lai-text');
    if (conLaiText) conLaiText.innerText = conLai.toLocaleString('vi-VN') + ' đ';

    const tableConLai = document.getElementById('detail-table-con-lai');
    if (tableConLai) tableConLai.innerText = conLai.toLocaleString('vi-VN') + ' đ';

    const inputThu = document.getElementById('detail-input-thu');
    if (inputThu) {
        inputThu.value = conLai;
        inputThu.max = conLai;
    }

    const debtRow = document.getElementById('detail-table-debt-row');
    const settledRow = document.getElementById('detail-table-settled-row');
    const trCod = document.getElementById('detail-tr-cod');

    if (conLai <= 0) {
        if (debtRow) debtRow.style.display = 'none';
        if (settledRow) settledRow.style.display = '';
        if (trCod) trCod.style.display = 'none';

        const collectContainer = document.getElementById('detail-collect-container');
        if (collectContainer) {
            collectContainer.innerHTML = `
                <div class="text-center py-2">
                    <div class="small text-success fw-bold"><i class="fas fa-check-double me-1"></i> Đơn hàng đã tất toán đủ 100% (Không còn nợ)</div>
                    <div class="small text-muted mt-1">Tổng đã thu: <strong>${daTt.toLocaleString('vi-VN')} đ</strong></div>
                </div>
            `;
            collectContainer.style.background = '#d1e7dd';
            collectContainer.style.border = '1px solid #badbcc';
        }
    }

    // Cập nhật danh sách ghi chú
    renderDetailNotes(ord.ghi_chu || '');
}

// 3. POLLING ĐỒNG BỘ REAL-TIME TRÊN TRANG CHI TIẾT (LIVE SYNC 2 CHIỀU)
function syncDetailOrderRealtime() {
    fetch('index.php?action=chitiethoadon&act=api_get_order&id=<?= (int)$hd['id_hoadon'] ?>')
    .then(r => r.json())
    .then(data => {
        if (!data || !data.status || !data.order) return;
        const ord = data.order;
        const newConLai = parseFloat(ord.con_lai || 0);
        const newDaTt = parseFloat(ord.da_thanh_toan || ord.tien_coc || 0);
        const newStatus = parseInt(ord.trang_thai);
        const newGhiChu = ord.ghi_chu || '';

        // Kiểm tra tiền thay đổi
        if (Math.abs(newConLai - currentDetailConLai) > 0.01 || Math.abs(newDaTt - currentDetailDaTt) > 0.01 || newGhiChu !== currentDetailGhiChu) {
            const diff = newDaTt - currentDetailDaTt;
            updateDetailOrderUI(ord);
            if (diff > 0) {
                showDetailToast(`💰 Khách hàng vừa chuyển khoản <b>+${diff.toLocaleString('vi-VN')} đ</b>! Hệ thống đã tự động ghi nhận trừ nợ.`, 'success');
            } else {
                showDetailToast('Thông tin thanh toán vừa được cập nhật!', 'info');
            }
        }

        // Kiểm tra trạng thái
        if (newStatus !== currentDetailStatus) {
            currentDetailStatus = newStatus;
            const sel = document.getElementById('detail-status-select');
            if (sel) sel.value = newStatus;
        }
    })
    .catch(() => {});
}

// Khởi chạy polling tự động
document.addEventListener('DOMContentLoaded', function() {
    setInterval(syncDetailOrderRealtime, 2500);
});
</script>

