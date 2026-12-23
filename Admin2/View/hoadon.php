<!-- QUẢN LÝ & NHẬP ĐƠN HÀNG (hoadon.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0"><i class="bi bi-receipt text-warning me-2"></i> Quản Lý & Nhập Đơn Hàng</h4>
        <span class="text-muted small">Theo dõi đơn mua sắm, đơn trúng đấu giá hoặc trực tiếp nhập đơn hàng mới vào hệ thống</span>
    </div>
    <div>
        <button type="button" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalCreateOrder">
            <i class="bi bi-plus-circle-fill me-1"></i> + Nhập Đơn Hàng Mới
        </button>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss rounded-3 py-2 small mb-4">
        <i class="bi bi-check-circle-fill me-1"></i> <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger rounded-3 py-2 small mb-4">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 100px;">Mã đơn</th>
                        <th>Khách hàng & SĐT</th>
                        <th>Địa chỉ giao hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Hình thức</th>
                        <th>Trạng thái</th>
                        <th style="width: 130px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danhsach_hd)): ?>
                        <?php foreach ($danhsach_hd as $hd): ?>
                            <tr id="admin-row-<?= $hd['id_hoadon'] ?>" data-id="<?= $hd['id_hoadon'] ?>" data-status="<?= $hd['trang_thai'] ?>" data-con-lai="<?= (float)$hd['con_lai'] ?>" data-da-tt="<?= (float)($hd['da_thanh_toan'] ?? $hd['tien_coc'] ?? 0) ?>">
                                <td class="fw-bold text-danger">#HD-<?= str_pad($hd['id_hoadon'], 5, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($hd['ten_nguoi_nhan']) ?></strong><br>
                                    <small class="text-muted"><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($hd['dien_thoai_nhan']) ?></small>
                                </td>
                                <td class="small" style="max-width: 220px;"><?= htmlspecialchars($hd['dia_chi_nhan']) ?></td>
                                <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($hd['ngay_dat'])) ?></td>
                                <td class="fw-bold fs-6 text-dark" id="admin-tien-cell-<?= $hd['id_hoadon'] ?>">
                                    <?= number_format($hd['tong_tien'], 0, ',', '.') ?> đ
                                    <?php if (isset($hd['tien_coc']) && (float)$hd['tien_coc'] > 0): ?>
                                        <div class="small text-muted mt-1" style="font-size: 0.78rem;">Đã thu: <strong id="admin-da-thu-<?= $hd['id_hoadon'] ?>"><?= number_format($hd['da_thanh_toan'] ?? $hd['tien_coc'], 0, ',', '.') ?> đ</strong></div>
                                        <div id="admin-debt-box-<?= $hd['id_hoadon'] ?>">
                                            <?php if ((float)$hd['con_lai'] > 0): ?>
                                                <div class="badge bg-danger text-white d-block text-start mt-1 fw-bold" id="admin-debt-badge-<?= $hd['id_hoadon'] ?>">Nợ: <?= number_format($hd['con_lai'], 0, ',', '.') ?> đ</div>
                                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill mt-1 py-0 px-2 fw-bold" id="admin-btn-thu-<?= $hd['id_hoadon'] ?>" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#modalThuTien<?= $hd['id_hoadon'] ?>">
                                                    <i class="bi bi-cash-stack me-1"></i> Thu tiền đợt
                                                </button>
                                            <?php else: ?>
                                                <div class="badge bg-success text-white d-block text-start mt-1 fw-normal"><i class="bi bi-check-all me-1"></i> Đã tất toán 100%</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($hd['loai_don'] == 1): ?>
                                        <span class="badge bg-danger"><i class="fa-solid fa-gavel me-1"></i> Đấu giá</span>
                                    <?php else: ?>
                                        <span class="badge bg-info"><i class="bi bi-bag me-1"></i> Mua sắm</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-inline-block">
                                        <input type="hidden" id="status-hd-<?= $hd['id_hoadon'] ?>" value="<?= $hd['trang_thai'] ?>">
                                        <select name="trang_thai" id="admin-status-sel-<?= $hd['id_hoadon'] ?>" class="form-select form-select-sm" onchange="changeAdminOrderStatus(<?= $hd['id_hoadon'] ?>, this.value)" style="width: 140px; font-weight: 600;">
                                            <option value="0" <?= ($hd['trang_thai'] == 0) ? 'selected' : '' ?>>Chờ xác nhận</option>
                                            <option value="1" <?= ($hd['trang_thai'] == 1) ? 'selected' : '' ?>>Đã xác nhận</option>
                                            <option value="2" <?= ($hd['trang_thai'] == 2) ? 'selected' : '' ?>>Đang giao hàng</option>
                                            <option value="3" <?= ($hd['trang_thai'] == 3) ? 'selected' : '' ?>>Hoàn thành</option>
                                            <option value="4" <?= ($hd['trang_thai'] == 4) ? 'selected' : '' ?>>Đã hủy</option>
                                        </select>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="index.php?action=chitiethoadon&id=<?= $hd['id_hoadon'] ?>" class="btn btn-sm btn-outline-primary" title="Xem chi tiết đơn">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="index.php?action=hoadon&act=delete&id=<?= $hd['id_hoadon'] ?>" class="btn btn-sm btn-outline-danger" title="Xóa đơn" onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                Chưa có đơn hàng nào trong hệ thống.<br>
                                <span class="small">Bấm nút <strong>"+ Nhập Đơn Hàng Mới"</strong> ở góc phải phía trên để tạo đơn hàng thủ công!</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL GHI NHẬN THU TIỀN TỪNG ĐỢT (LẺ TẺ / TẤT TOÁN) CHO CÁC ĐƠN ĐANG NỢ -->
<?php if (!empty($danhsach_hd)): ?>
    <?php foreach ($danhsach_hd as $hd): ?>
        <?php if (isset($hd['con_lai']) && (float)$hd['con_lai'] > 0): ?>
            <div class="modal fade" id="modalThuTien<?= $hd['id_hoadon'] ?>" tabindex="-1" aria-labelledby="modalThuTienLabel<?= $hd['id_hoadon'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header bg-dark text-white rounded-top-4">
                            <h5 class="modal-title font-serif text-warning" id="modalThuTienLabel<?= $hd['id_hoadon'] ?>">
                                <i class="bi bi-cash-stack me-2"></i> Ghi Nhận Thu Tiền #HD-<?= str_pad($hd['id_hoadon'], 5, '0', STR_PAD_LEFT) ?>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formAdminThuTien<?= $hd['id_hoadon'] ?>" onsubmit="submitAdminThuTien(event, <?= $hd['id_hoadon'] ?>)">
                            <input type="hidden" name="id_hoadon" value="<?= $hd['id_hoadon'] ?>">
                            <div class="modal-body p-4 text-start">
                                <div class="p-3 rounded-3 mb-3" style="background: #fdfaf5; border: 1.5px solid #ebd9c8;">
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Khách hàng:</span>
                                        <strong><?= htmlspecialchars($hd['ten_nguoi_nhan']) ?> (<?= htmlspecialchars($hd['dien_thoai_nhan']) ?>)</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Tổng giá trị đơn:</span>
                                        <strong><?= number_format($hd['tong_tien'], 0, ',', '.') ?> đ</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-muted">Đã thu lũy kế:</span>
                                        <span class="text-success fw-bold" id="admin-modal-da-thu-<?= $hd['id_hoadon'] ?>"><?= number_format($hd['da_thanh_toan'] ?? $hd['tien_coc'], 0, ',', '.') ?> đ</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-danger">SỐ TIỀN CÒN NỢ LẠI:</span>
                                        <span class="fs-5 fw-bold text-danger" id="admin-modal-con-lai-<?= $hd['id_hoadon'] ?>"><?= number_format($hd['con_lai'], 0, ',', '.') ?> VNĐ</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Số tiền thực thu đợt này (VNĐ) <span class="text-danger">*</span>:</label>
                                    <input type="number" name="so_tien_thu" id="admin-input-thu-<?= $hd['id_hoadon'] ?>" class="form-control fw-bold text-primary fs-5" value="<?= (int)$hd['con_lai'] ?>" max="<?= (int)$hd['con_lai'] ?>" min="1" step="any" required>
                                    <small class="text-muted fst-italic">Có thể chỉnh sửa số tiền nếu khách chỉ chuyển khoản / trả lẻ tẻ một phần tiền.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Hình thức thu tiền:</label>
                                    <select name="phuong_thuc" class="form-select">
                                        <option value="Chuyển khoản ngân hàng (MB Bank)">Chuyển khoản ngân hàng (MB Bank)</option>
                                        <option value="Tiền mặt (Tài xế xe tải thu COD)">Tiền mặt (Tài xế xe tải thu COD)</option>
                                        <option value="Tiền mặt tại Showroom">Tiền mặt tại Showroom</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Ghi chú đợt thu này:</label>
                                    <input type="text" name="ghi_chu_dot" id="admin-note-thu-<?= $hd['id_hoadon'] ?>" class="form-control" placeholder="VD: Khách chuyển đợt 2 khi xuất xưởng, Thu tiền mặt khi giao hàng...">
                                </div>
                            </div>
                            <div class="modal-footer bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
                                <button type="submit" id="admin-btn-submit-thu-<?= $hd['id_hoadon'] ?>" class="btn btn-success fw-bold rounded-pill px-4">
                                    <i class="bi bi-check2-circle me-1"></i> Xác Nhận Thu Tiền
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<!-- MODAL NHẬP / TẠO ĐƠN HÀNG MỚI -->
<div class="modal fade" id="modalCreateOrder" tabindex="-1" aria-labelledby="modalCreateOrderLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%);">
                <h5 class="modal-title font-serif" id="modalCreateOrderLabel">
                    <i class="bi bi-plus-circle text-warning me-2"></i> Nhập Đơn Hàng Mới Vào Hệ Thống
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?action=hoadon&act=create" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Gắn với tài khoản khách hàng:</label>
                            <select name="id_khachhang" id="selectKhachHang" class="form-select" onchange="autoFillCustomerInfo()">
                                <option value="1">Khách vãng lai / Trực tiếp tại Showroom</option>
                                <?php if (!empty($danhsach_kh)): ?>
                                    <?php foreach ($danhsach_kh as $kh): ?>
                                        <option value="<?= $kh['id_khachhang'] ?>" 
                                                data-name="<?= htmlspecialchars($kh['ten_khachhang']) ?>" 
                                                data-phone="<?= htmlspecialchars($kh['dien_thoai'] ?? '') ?>" 
                                                data-address="<?= htmlspecialchars($kh['dia_chi'] ?? '') ?>">
                                            <?= htmlspecialchars($kh['ten_khachhang']) ?> (<?= htmlspecialchars($kh['email']) ?> - <?= htmlspecialchars($kh['dien_thoai'] ?? '') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Họ và tên người nhận <span class="text-danger">*</span>:</label>
                            <input type="text" name="ten_nguoi_nhan" id="orderTenNhan" class="form-control" placeholder="Nhập họ tên người nhận" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Số điện thoại nhận hàng <span class="text-danger">*</span>:</label>
                            <input type="tel" name="dien_thoai_nhan" id="orderDienThoai" class="form-control" placeholder="Nhập số điện thoại" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Địa chỉ giao hàng <span class="text-danger">*</span>:</label>
                            <input type="text" name="dia_chi_nhan" id="orderDiaChi" class="form-control" placeholder="Nhập số nhà, tên đường, phường/xã, quận/huyện..." required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Ghi chú đơn hàng:</label>
                            <textarea name="ghi_chu" rows="2" class="form-control" placeholder="Ghi chú vận chuyển, yêu cầu bảo quản đồ gỗ..."></textarea>
                        </div>
                    </div>

                    <!-- CHỌN SẢN PHẨM VÀO ĐƠN HÀNG -->
                    <div class="p-3 rounded-3 mb-4" style="background: #fdfaf6; border: 1px solid #e8ded4;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0 text-dark"><i class="bi bi-box-seam text-warning me-1"></i> Sản phẩm trong đơn hàng:</h6>
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill" onclick="addProductRow()">
                                <i class="bi bi-plus-lg me-1"></i> Thêm món đồ
                            </button>
                        </div>

                        <div id="productRowsContainer">
                            <div class="row g-2 mb-2 align-items-center product-item-row">
                                <div class="col-md-8">
                                    <select name="product_ids[]" class="form-select product-select" required onchange="calculateOrderTotal()">
                                        <option value="">-- Chọn sản phẩm đồ gỗ --</option>
                                        <?php if (!empty($danhsach_sp)): ?>
                                            <?php foreach ($danhsach_sp as $sp): ?>
                                                <?php $price = ($sp['gia_ban'] > 0) ? $sp['gia_ban'] : $sp['gia_khoi_diem']; ?>
                                                <option value="<?= $sp['id_sanpham'] ?>" data-price="<?= $price ?>">
                                                    <?= htmlspecialchars($sp['ten_sanpham']) ?> - [<?= number_format($price, 0, ',', '.') ?> đ] (Kho: <?= $sp['so_luong_ton'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">SL:</span>
                                        <input type="number" name="quantities[]" class="form-control product-qty" value="1" min="1" onchange="calculateOrderTotal()" onkeyup="calculateOrderTotal()">
                                    </div>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeProductRow(this)">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                            <span class="text-muted fw-bold">TỔNG TIỀN ĐƠN HÀNG DỰ KIẾN:</span>
                            <span class="fs-5 fw-bold text-danger" id="totalPreview">0 đ</span>
                        </div>
                    </div>

                    <!-- THIẾT LẬP THANH TOÁN & TRẠNG THÁI -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Phương thức thanh toán:</label>
                            <select name="phuong_thuc_tt" class="form-select">
                                <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                                <option value="Chuyển khoản">Chuyển khoản ngân hàng</option>
                                <option value="Tiền mặt tại Showroom">Tiền mặt tại Showroom</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Trạng thái ban đầu:</label>
                            <select name="trang_thai" class="form-select">
                                <option value="0">Chờ xác nhận</option>
                                <option value="1">Đã xác nhận</option>
                                <option value="2">Đang giao hàng</option>
                                <option value="3" selected>Hoàn thành (Đã thanh toán & giao)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Phân loại đơn:</label>
                            <select name="loai_don" class="form-select">
                                <option value="0">Đơn hàng Mua sắm</option>
                                <option value="1">Đơn trúng Đấu giá</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                        <i class="bi bi-check-circle me-1"></i> Lưu & Tạo Đơn Hàng
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function autoFillCustomerInfo() {
    const sel = document.getElementById('selectKhachHang');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.name) {
        document.getElementById('orderTenNhan').value = opt.dataset.name || '';
        document.getElementById('orderDienThoai').value = opt.dataset.phone || '';
        document.getElementById('orderDiaChi').value = opt.dataset.address || '';
    }
}

function addProductRow() {
    const container = document.getElementById('productRowsContainer');
    const firstRow = container.querySelector('.product-item-row');
    if (firstRow) {
        const clone = firstRow.cloneNode(true);
        clone.querySelector('.product-select').selectedIndex = 0;
        clone.querySelector('.product-qty').value = 1;
        container.appendChild(clone);
    }
}

function removeProductRow(btn) {
    const container = document.getElementById('productRowsContainer');
    const rows = container.querySelectorAll('.product-item-row');
    if (rows.length > 1) {
        btn.closest('.product-item-row').remove();
        calculateOrderTotal();
    } else {
        alert('Đơn hàng cần có ít nhất 1 sản phẩm!');
    }
}

function calculateOrderTotal() {
    let total = 0;
    const rows = document.querySelectorAll('.product-item-row');
    rows.forEach(row => {
        const sel = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.product-qty');
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.price) {
            const price = parseFloat(opt.dataset.price) || 0;
            const qty = parseInt(qtyInput.value) || 1;
            total += (price * qty);
        }
    });
    document.getElementById('totalPreview').innerText = total.toLocaleString('vi-VN') + ' đ';
}

// TOAST THÔNG BÁO POPUP CHO ADMIN
function showAdminToast(message, type = 'success') {
    let toastContainer = document.getElementById('adminToastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'adminToastContainer';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }

    const toastId = 'toast_' + Date.now();
    let bgClass = 'bg-success';
    let icon = '<i class="bi bi-check-circle-fill fs-5 me-2"></i>';
    if (type === 'info') {
        bgClass = 'bg-primary';
        icon = '<i class="bi bi-info-circle-fill fs-5 me-2"></i>';
    } else if (type === 'warning') {
        bgClass = 'bg-warning text-dark';
        icon = '<i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>';
    } else if (type === 'danger') {
        bgClass = 'bg-danger';
        icon = '<i class="bi bi-x-circle-fill fs-5 me-2"></i>';
    }

    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    ${icon}
                    <div>${message}</div>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastEl = document.getElementById(toastId);
    const bsToast = new bootstrap.Toast(toastEl, { delay: 4500 });
    bsToast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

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

// 1. ADMIN CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (AJAX - KHÔNG LOAD LẠI TRANG)
function changeAdminOrderStatus(orderId, newStatus) {
    const sel = document.getElementById('admin-status-sel-' + orderId);
    const row = document.getElementById('admin-row-' + orderId);
    if (!sel) return;

    const fd = new FormData();
    fd.append('id_hoadon', orderId);
    fd.append('trang_thai', newStatus);

    sel.disabled = true;
    fetch('index.php?action=hoadon&act=api_update_status', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        sel.disabled = false;
        if (data.status) {
            if (row) {
                row.dataset.status = newStatus;
                flashElement(row, '#c3e6cb');
            }
            showAdminToast(data.message, 'success');
        } else {
            showAdminToast(data.message || 'Cập nhật thất bại!', 'danger');
        }
    })
    .catch(err => {
        sel.disabled = false;
        console.error(err);
        showAdminToast('Không thể kết nối đến máy chủ!', 'danger');
    });
}

// 2. ADMIN GHI NHẬN THU TIỀN ĐỢT (AJAX - KHÔNG LOAD LẠI TRANG)
function submitAdminThuTien(e, orderId) {
    e.preventDefault();
    const form = document.getElementById('formAdminThuTien' + orderId);
    const btnSubmit = document.getElementById('admin-btn-submit-thu-' + orderId);
    if (!form) return;

    const fd = new FormData(form);
    const originalBtnHtml = btnSubmit ? btnSubmit.innerHTML : '';
    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang ghi nhận...';
    }

    fetch('index.php?action=hoadon&act=api_collect_installment', {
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
            // Đóng modal thu tiền
            const modalEl = document.getElementById('modalThuTien' + orderId);
            if (modalEl) {
                const modalObj = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modalObj.hide();
            }

            showAdminToast(data.message, 'success');

            const ord = data.order;
            const row = document.getElementById('admin-row-' + orderId);
            if (ord) {
                const conLai = parseFloat(ord.con_lai || 0);
                const daTt = parseFloat(ord.da_thanh_toan || ord.tien_coc || 0);

                // Cập nhật hiển thị đã thu
                const daThuEl = document.getElementById('admin-da-thu-' + orderId);
                if (daThuEl) daThuEl.innerText = daTt.toLocaleString('vi-VN') + ' đ';

                // Cập nhật debt box
                const debtBox = document.getElementById('admin-debt-box-' + orderId);
                if (debtBox) {
                    if (conLai <= 0) {
                        debtBox.innerHTML = '<div class="badge bg-success text-white d-block text-start mt-1 fw-normal"><i class="bi bi-check-all me-1"></i> Đã tất toán 100%</div>';
                    } else {
                        debtBox.innerHTML = `
                            <div class="badge bg-danger text-white d-block text-start mt-1 fw-bold" id="admin-debt-badge-${orderId}">Nợ: ${conLai.toLocaleString('vi-VN')} đ</div>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill mt-1 py-0 px-2 fw-bold" id="admin-btn-thu-${orderId}" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#modalThuTien${orderId}">
                                <i class="bi bi-cash-stack me-1"></i> Thu tiền đợt
                            </button>
                        `;
                    }
                }

                // Cập nhật giá trị hiển thị trong modal
                const modalDaThu = document.getElementById('admin-modal-da-thu-' + orderId);
                if (modalDaThu) modalDaThu.innerText = daTt.toLocaleString('vi-VN') + ' đ';
                const modalConLai = document.getElementById('admin-modal-con-lai-' + orderId);
                if (modalConLai) modalConLai.innerText = conLai.toLocaleString('vi-VN') + ' VNĐ';
                const inputThu = document.getElementById('admin-input-thu-' + orderId);
                if (inputThu) {
                    inputThu.value = conLai;
                    inputThu.max = conLai;
                }

                if (row) {
                    row.dataset.conLai = conLai;
                    row.dataset.daTt = daTt;
                    flashElement(row, '#c3e6cb');
                }
            }
        } else {
            showAdminToast(data.message || 'Lỗi khi thu tiền!', 'danger');
        }
    })
    .catch(err => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalBtnHtml;
        }
        console.error(err);
        showAdminToast('Không thể kết nối đến máy chủ!', 'danger');
    });
}

// 3. ADMIN POLLING ĐỒNG BỘ THỜI GIAN THỰC (LIVE SYNC 2 CHIỀU KHÔNG LOAD TRANG)
function syncAdminOrdersRealtime() {
    fetch('index.php?action=hoadon&act=api_sync_orders')
    .then(r => r.json())
    .then(data => {
        if (!data || !data.status || !Array.isArray(data.orders)) return;

        data.orders.forEach(ord => {
            const row = document.getElementById('admin-row-' + ord.id_hoadon);
            if (!row) return;

            let hasChanged = false;
            const currentStatus = parseInt(row.dataset.status);
            const newStatus = parseInt(ord.trang_thai);

            const currentConLai = parseFloat(row.dataset.conLai || 0);
            const newConLai = parseFloat(ord.con_lai || 0);

            const currentDaTt = parseFloat(row.dataset.daTt || 0);
            const newDaTt = parseFloat(ord.da_thanh_toan || ord.tien_coc || 0);

            // Kiểm tra trạng thái
            if (currentStatus !== newStatus) {
                row.dataset.status = newStatus;
                hasChanged = true;
                const sel = document.getElementById('admin-status-sel-' + ord.id_hoadon);
                if (sel) sel.value = newStatus;
            }

            // Kiểm tra tiền đã thu / nợ (Do khách vừa chuyển khoản hoặc thu đợt)
            if (Math.abs(currentConLai - newConLai) > 0.01 || Math.abs(currentDaTt - newDaTt) > 0.01) {
                row.dataset.conLai = newConLai;
                row.dataset.daTt = newDaTt;
                hasChanged = true;

                // Cập nhật text đã thu
                const daThuEl = document.getElementById('admin-da-thu-' + ord.id_hoadon);
                if (daThuEl) daThuEl.innerText = newDaTt.toLocaleString('vi-VN') + ' đ';

                // Cập nhật debt box
                const debtBox = document.getElementById('admin-debt-box-' + ord.id_hoadon);
                if (debtBox) {
                    if (newConLai <= 0) {
                        debtBox.innerHTML = '<div class="badge bg-success text-white d-block text-start mt-1 fw-normal"><i class="bi bi-check-all me-1"></i> Đã tất toán 100%</div>';
                    } else {
                        debtBox.innerHTML = `
                            <div class="badge bg-danger text-white d-block text-start mt-1 fw-bold" id="admin-debt-badge-${ord.id_hoadon}">Nợ: ${newConLai.toLocaleString('vi-VN')} đ</div>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill mt-1 py-0 px-2 fw-bold" id="admin-btn-thu-${ord.id_hoadon}" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#modalThuTien${ord.id_hoadon}">
                                <i class="bi bi-cash-stack me-1"></i> Thu tiền đợt
                            </button>
                        `;
                    }
                }

                // Cập nhật modal
                const modalDaThu = document.getElementById('admin-modal-da-thu-' + ord.id_hoadon);
                if (modalDaThu) modalDaThu.innerText = newDaTt.toLocaleString('vi-VN') + ' đ';
                const modalConLai = document.getElementById('admin-modal-con-lai-' + ord.id_hoadon);
                if (modalConLai) modalConLai.innerText = newConLai.toLocaleString('vi-VN') + ' VNĐ';
                const inputThu = document.getElementById('admin-input-thu-' + ord.id_hoadon);
                if (inputThu) {
                    inputThu.value = newConLai;
                    inputThu.max = newConLai;
                }

                const diff = newDaTt - currentDaTt;
                if (diff > 0) {
                    showAdminToast(`💰 Đơn #HD-${String(ord.id_hoadon).padStart(5, '0')}: Khách vừa chuyển khoản <b>+${diff.toLocaleString('vi-VN')} đ</b>! Hệ thống đã tự động trừ nợ.`, 'success');
                } else {
                    showAdminToast(`Thông tin tài chính đơn #HD-${String(ord.id_hoadon).padStart(5, '0')} vừa được cập nhật.`, 'info');
                }
            }

            if (hasChanged) {
                flashElement(row, '#ffeeba');
            }
        });
    })
    .catch(() => {
        // Im lặng khi polling mạng chập chờn
    });
}

// Chạy polling đồng bộ tự động mỗi 2.5s
document.addEventListener('DOMContentLoaded', function() {
    setInterval(syncAdminOrdersRealtime, 2500);
});
</script>
