<!-- FORM THÊM / SỬA SẢN PHẨM (edithanghoa.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0"><?= ($is_edit) ? 'Chỉnh Sửa Thông Tin Sản Phẩm' : 'Thêm Sản Phẩm Nội Thất Mới' ?></h4>
        <span class="text-muted small">Cập nhật thông tin chi tiết, album ảnh xưởng mộc và video hiện vật</span>
    </div>
    <a href="index.php?action=hanghoa" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger rounded-3 py-2 small mb-4"><?= htmlspecialchars($error_msg) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
    <form action="index.php?action=edithanghoa&act=<?= ($is_edit) ? 'update' : 'create' ?>" method="POST" enctype="multipart/form-data" id="productForm">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_sanpham" value="<?= $sp['id_sanpham'] ?>">
        <?php endif; ?>
        <input type="hidden" name="gallery_json" id="galleryJsonInput" value="<?= htmlspecialchars(json_encode($current_gallery ?? [])) ?>">

        <div class="row g-4">
            <!-- Tên sản phẩm -->
            <div class="col-md-8">
                <label class="form-label small fw-bold text-muted">Tên tác phẩm / Món đồ gỗ <span class="text-danger">*</span>:</label>
                <input type="text" name="ten_sanpham" class="form-control" value="<?= htmlspecialchars($sp['ten_sanpham'] ?? '') ?>" placeholder="Nhập tên sản phẩm / món đồ gỗ..." required>
            </div>

            <!-- Danh mục -->
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Danh mục phân loại <span class="text-danger">*</span>:</label>
                <select name="id_loai" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id_loai'] ?>" <?= (isset($sp['id_loai']) && $sp['id_loai'] == $cat['id_loai']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['ten_loai']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Giá bán & Giá khởi điểm -->
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Giá bán trực tiếp (Mua ngay):</label>
                <div class="input-group">
                    <input type="number" name="gia_ban" class="form-control" value="<?= $sp['gia_ban'] ?? 0 ?>" step="100000">
                    <span class="input-group-text bg-light">VNĐ</span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Giá sàn khởi điểm (Nếu đấu giá):</label>
                <div class="input-group">
                    <input type="number" name="gia_khoi_diem" class="form-control" value="<?= $sp['gia_khoi_diem'] ?? 0 ?>" step="100000">
                    <span class="input-group-text bg-light">VNĐ</span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Số lượng tồn kho:</label>
                <input type="number" name="so_luong_ton" class="form-control" value="<?= $sp['so_luong_ton'] ?? 1 ?>" min="0" required>
            </div>

            <!-- Chất liệu & Tình trạng -->
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Chất liệu gỗ chế tác:</label>
                <textarea name="chat_lieu" rows="2" class="form-control" placeholder="Nhập chất liệu gỗ chế tác (ví dụ: Gỗ gụ mật, vân tuyển chọn...)..."><?= htmlspecialchars($sp['chat_lieu'] ?? '') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Tình trạng bảo tồn & vecni:</label>
                <textarea name="tinh_trang" rows="2" class="form-control" placeholder="Nhập tình trạng bảo tồn và vecni..."><?= htmlspecialchars($sp['tinh_trang'] ?? '') ?></textarea>
            </div>

            <!-- Kích thước & Xuất xứ -->
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Kích thước chi tiết (Dài x Rộng x Cao):</label>
                <textarea name="kich_thuoc" rows="2" class="form-control" placeholder="Nhập kích thước chi tiết (Đoản ghế, bàn, đôn...)..."><?= htmlspecialchars($sp['kich_thuoc'] ?? '') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Xuất xứ & Niên đại tác phẩm:</label>
                <textarea name="xuat_xu" rows="2" class="form-control" placeholder="Nhập xuất xứ và niên đại tác phẩm (nghệ nhân, vùng miền...)..."><?= htmlspecialchars($sp['xuat_xu'] ?? '') ?></textarea>
            </div>

            <!-- Hình thức kinh doanh & Nổi bật -->
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Hình thức kinh doanh:</label>
                <select name="loai_hinh" class="form-select">
                    <option value="0" <?= (isset($sp['loai_hinh']) && $sp['loai_hinh'] == 0) ? 'selected' : '' ?>>Chỉ bán trực tiếp (Mua ngay)</option>
                    <option value="1" <?= (isset($sp['loai_hinh']) && $sp['loai_hinh'] == 1) ? 'selected' : '' ?>>Chỉ đưa lên sàn Đấu Giá</option>
                    <option value="2" <?= (isset($sp['loai_hinh']) && $sp['loai_hinh'] == 2) ? 'selected' : '' ?>>Cả hai (Cho phép mua ngay & đấu giá)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted">Sản phẩm nổi bật trang chủ:</label>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="noi_bat" value="1" id="noiBatSwitch" <?= (!empty($sp['noi_bat'])) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="noiBatSwitch">Ghim làm sản phẩm nổi bật</label>
                </div>
            </div>

            <!-- 1. HÌNH ẢNH ĐẠI DIỆN CHÍNH -->
            <div class="col-md-12">
                <div class="p-3 rounded-3" style="background: #faf7f2; border: 1px solid #ebdcd0;">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="fas fa-image text-warning me-1"></i> Ảnh đại diện chính sản phẩm (Thumbnail hiển thị danh sách):
                    </label>
                    <div class="d-flex align-items-center gap-3 mt-2">
                        <?php if (!empty($sp['hinh_anh'])): ?>
                            <img src="../Content/imagetourdien/<?= htmlspecialchars($sp['hinh_anh']) ?>" class="rounded-3 shadow-sm" style="width: 75px; height: 75px; object-fit: cover; border: 2px solid #c99738;" alt="Ảnh chính">
                            <input type="hidden" name="hinh_anh_old" value="<?= htmlspecialchars($sp['hinh_anh']) ?>">
                        <?php endif; ?>
                        <div class="flex-grow-1">
                            <input type="file" name="hinh_anh" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-1">Chọn ảnh mới để thay thế ảnh đại diện chính (Hỗ trợ jpg, png, webp).</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. BỘ SƯU TẬP NHIỀU ẢNH CHI TIẾT (GALLERY 8 GÓC CHỤP) -->
            <div class="col-md-12">
                <div class="p-3 rounded-3" style="background: #fdfaf5; border: 1.5px solid #dfb158;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                        <div>
                            <h6 class="font-serif fw-bold text-dark m-0">
                                <i class="fas fa-images text-warning me-1"></i> Album Bộ Sưu Tập Nhiều Ảnh Chi Tiết (Gallery)
                            </h6>
                            <span class="text-muted small">Thêm, xóa từng góc chụp cận cảnh tác phẩm để khách ngắm chi tiết mộc</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill" onclick="quickAdd8Angles()">
                            <i class="fas fa-bolt text-warning me-1"></i> ⚡ Thêm nhanh trọn bộ 8 góc chụp
                        </button>
                    </div>

                    <!-- Lưới ảnh hiện tại trong Gallery -->
                    <div class="row g-2 mb-3" id="galleryContainer">
                        <!-- Rendered by JavaScript -->
                    </div>

                    <!-- Ô chọn thêm ảnh vào Gallery -->
                    <div class="row g-2 align-items-center pt-2 border-top">
                        <div class="col-md-8">
                            <select id="selectAddImage" class="form-select form-select-sm">
                                <option value="">-- Chọn ảnh có sẵn trong kho để thêm vào Album --</option>
                                <?php foreach ($available_images as $imgFile): ?>
                                    <option value="<?= htmlspecialchars($imgFile) ?>"><?= htmlspecialchars($imgFile) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-sm btn-warning w-100 fw-bold rounded-pill text-dark" onclick="addImageToGallery()">
                                <i class="fas fa-plus me-1"></i> Thêm vào Album
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. VIDEO SẢN PHẨM & ẢNH BÌA VIDEO -->
            <div class="col-md-12">
                <div class="p-3 rounded-3" style="background: #f8fafc; border: 1.5px solid #cbd5e1;">
                    <h6 class="font-serif fw-bold text-dark mb-2">
                        <i class="fas fa-video text-danger me-1"></i> Video Giới Thiệu Hiện Vật & Ảnh Bìa (Cover)
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-muted">Đường dẫn Video YouTube (Hỗ trợ link thường hoặc youtu.be):</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-danger"><i class="fab fa-youtube"></i></span>
                                <input type="url" name="video_url" id="videoUrlInput" class="form-control" value="<?= htmlspecialchars($sp['video_url'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=..." oninput="updateVideoPreview()">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted">Ảnh bìa video (Video Cover):</label>
                            <select name="video_cover" id="videoCoverSelect" class="form-select" onchange="updateVideoPreview()">
                                <option value="">-- Chọn ảnh bìa video --</option>
                                <?php foreach ($available_images as $imgFile): ?>
                                    <option value="<?= htmlspecialchars($imgFile) ?>" <?= (isset($sp['video_cover']) && $sp['video_cover'] == $imgFile) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($imgFile) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Khung preview video -->
                    <div id="videoPreviewBox" class="mt-3 p-2 rounded-3 text-center border" style="background: #0f172a; display: none;">
                        <iframe id="videoIframe" width="100%" height="280" style="max-width: 600px; border-radius: 8px; border: none;" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Mô tả chi tiết -->
            <div class="col-md-12">
                <label class="form-label small fw-bold text-muted">Mô tả chi tiết & Đánh giá nghệ nhân:</label>
                <textarea name="mo_ta" rows="6" class="form-control" placeholder="Nhập mô tả chi tiết, chất gỗ, hoa văn đục chạm..."><?= htmlspecialchars($sp['mo_ta'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
            <a href="index.php?action=hanghoa" class="btn btn-outline-secondary rounded-pill px-4">Hủy bỏ</a>
            <button type="submit" class="btn btn-admin-gold rounded-pill px-5 fw-bold">
                <i class="fas fa-save me-1"></i> <?= ($is_edit) ? 'Cập Nhật Sản Phẩm' : 'Lưu Sản Phẩm Mới' ?>
            </button>
        </div>
    </form>
</div>

<script>
// Quản lý Gallery danh sách nhiều ảnh
let galleryList = <?= json_encode($current_gallery ?? []) ?>;

function renderGalleryUI() {
    const container = document.getElementById('galleryContainer');
    const input = document.getElementById('galleryJsonInput');
    input.value = JSON.stringify(galleryList);

    if (galleryList.length === 0) {
        container.innerHTML = '<div class="col-12 text-muted small py-2 fst-italic">Chưa có ảnh phụ nào trong album. Hãy chọn ảnh bên dưới hoặc bấm nút "Thêm nhanh 8 góc chụp".</div>';
        return;
    }

    container.innerHTML = galleryList.map((file, idx) => `
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="position-relative rounded-3 overflow-hidden shadow-sm border bg-white p-1 text-center" style="border-color: #ebdcd0 !important;">
                <img src="../Content/imagetourdien/${file}" style="width: 100%; height: 85px; object-fit: cover; border-radius: 4px;" onerror="this.src='../Content/imagetourdien/default_avatar.jpg'">
                <div class="small text-truncate mt-1 text-dark" style="font-size: 0.72rem;" title="${file}">${file}</div>
                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; font-size: 0.65rem;" onclick="removeGalleryImage(${idx})" title="Xóa ảnh này">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `).join('');
}

function addImageToGallery() {
    const sel = document.getElementById('selectAddImage');
    const val = sel.value;
    if (!val) {
        alert('Vui lòng chọn một ảnh để thêm!');
        return;
    }
    if (!galleryList.includes(val)) {
        galleryList.push(val);
        renderGalleryUI();
    }
    sel.value = '';
}

function removeGalleryImage(idx) {
    if (confirm('Bạn có chắc muốn xóa góc ảnh này khỏi album?')) {
        galleryList.splice(idx, 1);
        renderGalleryUI();
    }
}

function quickAdd8Angles() {
    const angles = [
        'truong_ky_co_do_xuong.jpg',
        'truong_ky_co_do_doan.jpg',
        'truong_ky_co_do_tua.jpg',
        'truong_ky_co_do_ban.jpg',
        'truong_ky_co_do_chan.jpg',
        'thumb_7.jpg',
        'thumb_8.jpg'
    ];
    angles.forEach(a => {
        if (!galleryList.includes(a)) {
            galleryList.push(a);
        }
    });
    renderGalleryUI();
}

function updateVideoPreview() {
    const url = document.getElementById('videoUrlInput').value.trim();
    const box = document.getElementById('videoPreviewBox');
    const iframe = document.getElementById('videoIframe');

    if (!url) {
        box.style.display = 'none';
        iframe.src = '';
        return;
    }

    let embedUrl = '';
    if (url.includes('youtube.com/watch?v=')) {
        const id = url.split('v=')[1]?.split('&')[0];
        embedUrl = `https://www.youtube.com/embed/${id}`;
    } else if (url.includes('youtu.be/')) {
        const id = url.split('youtu.be/')[1]?.split('?')[0];
        embedUrl = `https://www.youtube.com/embed/${id}`;
    } else if (url.includes('youtube.com/embed/')) {
        embedUrl = url;
    }

    if (embedUrl) {
        iframe.src = embedUrl;
        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}

// Khởi tạo
document.addEventListener('DOMContentLoaded', function() {
    renderGalleryUI();
    updateVideoPreview();
});
</script>