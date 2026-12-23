<!-- VIEW ADMIN: thongtin.php (Quản Lý Thông Tin Showroom & Hotline Cửa Hàng) -->
<div class="row g-4">
    <!-- CỘT 1: FORM THÊM / CẬP NHẬT THÔNG TIN -->
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-serif">
                    <i class="bi bi-pencil-square text-warning me-2"></i>
                    <?= $edit_item ? 'Cập Nhật Cơ Sở #' . $edit_item['id_thongtin'] : 'Thêm Cơ Sở Showroom Mới' ?>
                </h5>
                <?php if ($edit_item): ?>
                    <a href="index.php?action=thongtin" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-plus-lg me-1"></i> Tạo mới
                    </a>
                <?php endif; ?>
            </div>
            <div class="admin-card-body">
                <form action="index.php?action=thongtin&act=<?= $edit_item ? 'edit_action' : 'add_action' ?>" method="POST">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id_thongtin" value="<?= $edit_item['id_thongtin'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên Cửa Hàng / Chi Nhánh: <span class="text-danger">*</span></label>
                        <input type="text" name="ten_tiem" class="form-control" required 
                               placeholder="Ví dụ: Mộc Cổ Xưa - Trụ Sở Chính" 
                               value="<?= htmlspecialchars($edit_item['ten_tiem'] ?? '') ?>">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số Điện Thoại / Hotline: <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone-fill text-warning"></i></span>
                                <input type="text" name="hotline" class="form-control" required 
                                       placeholder="Ví dụ: 0708.362.513" 
                                       value="<?= htmlspecialchars($edit_item['hotline'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email Tiệm: <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill text-warning"></i></span>
                                <input type="email" name="email" class="form-control" required 
                                       placeholder="Ví dụ: dangnhattrinhtran@gmail.com" 
                                       value="<?= htmlspecialchars($edit_item['email'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Địa Chỉ Showroom: <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt-fill text-warning"></i></span>
                            <input type="text" name="dia_chi" class="form-control" required 
                                   placeholder="Ví dụ: 553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh" 
                                   value="<?= htmlspecialchars($edit_item['dia_chi'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Thời Gian Mở Cửa:</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock-fill text-warning"></i></span>
                            <input type="text" name="gio_mo_cua" class="form-control" 
                                   placeholder="Ví dụ: 08:00 - 21:00 (Tất cả các ngày trong tuần)" 
                                   value="<?= htmlspecialchars($edit_item['gio_mo_cua'] ?? '08:00 - 21:00 (Hàng ngày)') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Lời Giới Thiệu / Slogan Tiệm:</label>
                        <textarea name="gioi_thieu" class="form-control" rows="3" 
                                  placeholder="Mô tả ngắn gọn về thương hiệu và dịch vụ của tiệm..."><?= htmlspecialchars($edit_item['gioi_thieu'] ?? '') ?></textarea>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="la_chinh" id="la_chinh" 
                               value="1" <?= (!empty($edit_item['la_chinh']) || !$edit_item) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-warning" for="la_chinh">
                            <i class="bi bi-star-fill me-1"></i> Đặt làm cơ sở chính (Hiển thị trực tiếp ở Header & Footer)
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold px-4">
                            <i class="bi bi-check2-circle me-1"></i> <?= $edit_item ? 'Lưu Thay Đổi' : 'Thêm Cơ Sở' ?>
                        </button>
                        <?php if ($edit_item): ?>
                            <a href="index.php?action=thongtin" class="btn btn-secondary">Hủy bỏ</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CỘT 2: DANH SÁCH CÁC CƠ SỞ / SHOWROOM -->
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-serif">
                    <i class="bi bi-buildings text-warning me-2"></i> Danh Sách Chi Nhánh & Showroom (<?= count($list_thongtin) ?>)
                </h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Tên & Địa Chỉ Showroom</th>
                                <th>Liên Hệ</th>
                                <th class="text-center" style="width: 130px;">Hiển Thị</th>
                                <th class="text-center" style="width: 140px;">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($list_thongtin)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Chưa có thông tin cơ sở nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($list_thongtin as $idx => $st): ?>
                                    <tr class="<?= $st['la_chinh'] ? 'table-warning bg-opacity-25' : '' ?>">
                                        <td class="text-center fw-bold"><?= $idx + 1 ?></td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($st['ten_tiem']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($st['dia_chi']) ?></div>
                                            <div class="small text-secondary"><i class="bi bi-clock me-1"></i><?= htmlspecialchars($st['gio_mo_cua']) ?></div>
                                        </td>
                                        <td>
                                            <div class="small"><i class="bi bi-telephone-fill me-1 text-success"></i><strong><?= htmlspecialchars($st['hotline']) ?></strong></div>
                                            <div class="small text-muted"><i class="bi bi-envelope me-1 text-primary"></i><?= htmlspecialchars($st['email']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($st['la_chinh']): ?>
                                                <span class="badge bg-warning text-dark px-2 py-1">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Cơ sở chính
                                                </span>
                                            <?php else: ?>
                                                <a href="index.php?action=thongtin&act=set_primary&id=<?= $st['id_thongtin'] ?>" 
                                                   class="btn btn-outline-secondary btn-sm py-0 px-2" title="Đặt làm cơ sở chính">
                                                    <i class="bi bi-star me-1"></i> Chọn làm chính
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?action=thongtin&edit_id=<?= $st['id_thongtin'] ?>" 
                                                   class="btn btn-outline-warning" title="Chỉnh sửa">
                                                    <i class="bi bi-pencil-square"></i> Sửa
                                                </a>
                                                <?php if (count($list_thongtin) > 1): ?>
                                                    <a href="javascript:void(0);" 
                                                       onclick="confirmDeleteThongTin(<?= $st['id_thongtin'] ?>, '<?= htmlspecialchars($st['ten_tiem'], ENT_QUOTES) ?>')"
                                                       class="btn btn-outline-danger" title="Xóa cơ sở">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDeleteThongTin(id, name) {
    Swal.fire({
        title: 'Xác nhận xóa?',
        text: 'Bạn có chắc chắn muốn xóa cơ sở "' + name + '" không?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Đồng ý xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?action=thongtin&act=delete&id=' + id;
        }
    });
}

<?php if (!empty($_SESSION['flash_success'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Thành công!',
        text: '<?= addslashes($_SESSION['flash_success']) ?>',
        timer: 2500,
        showConfirmButton: false
    });
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    Swal.fire({
        icon: 'error',
        title: 'Lỗi!',
        text: '<?= addslashes($_SESSION['flash_error']) ?>'
    });
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>
</script>
