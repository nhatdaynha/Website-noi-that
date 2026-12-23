<!-- THÊM DANH MỤC (addloaisanpham.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Thêm Danh Mục Đồ Gỗ Mới</h4>
        <span class="text-muted small">Tạo danh mục mới cho các tác phẩm nội thất</span>
    </div>
    <a href="index.php?action=loaisanpham" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
    <form action="index.php?action=addloaisanpham&act=insert" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Tên danh mục <span class="text-danger">*</span>:</label>
            <input type="text" name="ten_loai" class="form-control" placeholder="Nhập tên danh mục phân loại..." required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Hình ảnh đại diện danh mục:</label>
            <input type="file" name="hinh_anh" class="form-control" accept="image/*">
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted">Mô tả ngắn danh mục:</label>
            <textarea name="mo_ta" rows="3" class="form-control" placeholder="Nhập mô tả ngắn về danh mục này..."></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="index.php?action=loaisanpham" class="btn btn-outline-secondary rounded-pill px-4">Hủy bỏ</a>
            <button type="submit" class="btn btn-admin-gold rounded-pill px-5 fw-bold">
                <i class="fas fa-save me-1"></i> Lưu Danh Mục
            </button>
        </div>
    </form>
</div>
