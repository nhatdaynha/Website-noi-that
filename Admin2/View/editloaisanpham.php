<!-- SỬA DANH MỤC (editloaisanpham.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Chỉnh Sửa Danh Mục Đồ Gỗ</h4>
        <span class="text-muted small">Cập nhật thông tin danh mục #L-<?= $loai['id_loai'] ?></span>
    </div>
    <a href="index.php?action=loaisanpham" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
    <form action="index.php?action=editloaisanpham&act=update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_loai" value="<?= $loai['id_loai'] ?>">

        <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Tên danh mục <span class="text-danger">*</span>:</label>
            <input type="text" name="ten_loai" class="form-control" value="<?= htmlspecialchars($loai['ten_loai']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Hình ảnh đại diện danh mục:</label>
            <div class="d-flex align-items-center gap-3">
                <?php if (!empty($loai['hinh_anh'])): ?>
                    <img src="../Content/imagetourdien/<?= htmlspecialchars($loai['hinh_anh']) ?>" class="table-thumb" alt="">
                    <input type="hidden" name="hinh_anh_old" value="<?= htmlspecialchars($loai['hinh_anh']) ?>">
                <?php endif; ?>
                <input type="file" name="hinh_anh" class="form-control" accept="image/*">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted">Mô tả ngắn danh mục:</label>
            <textarea name="mo_ta" rows="3" class="form-control"><?= htmlspecialchars($loai['mo_ta']) ?></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="index.php?action=loaisanpham" class="btn btn-outline-secondary rounded-pill px-4">Hủy bỏ</a>
            <button type="submit" class="btn btn-admin-gold rounded-pill px-5 fw-bold">
                <i class="fas fa-save me-1"></i> Cập Nhật Danh Mục
            </button>
        </div>
    </form>
</div>
