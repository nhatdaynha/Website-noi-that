<!-- DANH SÁCH SẢN PHẨM BÁN TRỰC TIẾP (sanpham.php) -->
<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Nội Thất Gỗ Mua Ngay</li>
            </ol>
        </nav>
        <h1 class="font-serif text-white m-0"><i class="bi bi-shop text-warning me-2"></i> Đồ Nội Thất Gỗ Cổ Điển Bán Trực Tiếp</h1>
        <p class="text-light opacity-75 small m-0 mt-1">Hàng có sẵn tại Showroom - Giá niêm yết chuẩn - Kiểm tra mộc trước khi nhận</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <!-- BỘ LỌC TÌM KIẾM SIDEBAR -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 90px; background: #ffffff;">
                <h4 class="font-serif text-dark mb-3"><i class="bi bi-funnel text-warning me-2"></i> Bộ Lọc Tìm Kiếm</h4>
                
                <form action="index.php" method="GET">
                    <input type="hidden" name="action" value="sanpham">

                    <!-- Tìm từ khóa -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Từ khóa sản phẩm:</label>
                        <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Nhập tên đồ gỗ..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                    </div>

                    <!-- Danh mục -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Danh mục nội thất:</label>
                        <select name="id_loai" class="form-select form-select-sm">
                            <option value="0">-- Tất cả danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id_loai'] ?>" <?= ($id_loai == $cat['id_loai']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['ten_loai']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Khoảng giá -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Khoảng giá:</label>
                        <select name="price_range" class="form-select form-select-sm">
                            <option value="">-- Tất cả mức giá --</option>
                            <option value="under_15m" <?= ($price_range === 'under_15m') ? 'selected' : '' ?>>Dưới 15 triệu</option>
                            <option value="15m_30m" <?= ($price_range === '15m_30m') ? 'selected' : '' ?>>Từ 15 - 30 triệu</option>
                            <option value="over_30m" <?= ($price_range === 'over_30m') ? 'selected' : '' ?>>Trên 30 triệu</option>
                        </select>
                    </div>

                    <!-- Sắp xếp -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Sắp xếp theo:</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="">-- Mới nhất --</option>
                            <option value="price_asc" <?= ($sort === 'price_asc') ? 'selected' : '' ?>>Giá tăng dần</option>
                            <option value="price_desc" <?= ($sort === 'price_desc') ? 'selected' : '' ?>>Giá giảm dần</option>
                            <option value="view_desc" <?= ($sort === 'view_desc') ? 'selected' : '' ?>>Xem nhiều nhất</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold rounded-pill mb-2">
                        <i class="bi bi-search me-1"></i> Áp Dụng Lọc
                    </button>
                    <a href="index.php?action=sanpham" class="btn btn-outline-secondary btn-sm w-100 rounded-pill">
                        <i class="bi bi-arrow-clockwise me-1"></i> Đặt lại bộ lọc
                    </a>
                </form>
            </div>
        </div>

        <!-- DANH SÁCH SẢN PHẨM -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted small">Tìm thấy <strong><?= $total_records ?></strong> sản phẩm phù hợp</span>
            </div>

            <div class="row g-4">
                <?php if (!empty($danhsach_sp)): ?>
                    <?php foreach ($danhsach_sp as $sp): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="product-card">
                                <div class="product-img-box">
                                    <img src="Content/imagetourdien/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_sanpham']) ?>">
                                    <span class="product-badge-direct">MUA NGAY</span>
                                </div>
                                <div class="product-body">
                                    <div class="product-material-tag" title="<?= htmlspecialchars(($sp['chat_lieu'] ?? '') . ' | ' . ($sp['tinh_trang'] ?? '')) ?>">
    <i class="bi bi-tree text-warning me-1"></i> <?= htmlspecialchars($sp['chat_lieu'] ?? 'Gỗ quý') ?> | <?= htmlspecialchars(mb_strimwidth($sp['tinh_trang'] ?? 'Nguyên mộc xưa', 0, 24, '...')) ?>
</div>
                                    <h4 class="product-title">
                                        <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>">
                                            <?= htmlspecialchars($sp['ten_sanpham']) ?>
                                        </a>
                                    </h4>
                                    <div class="product-price-box">
                                        <div>
                                            <span class="d-block text-muted small">Giá bán:</span>
                                            <span class="product-price"><?= number_format($sp['gia_ban'], 0, ',', '.') ?> đ</span>
                                        </div>
                                        <button type="button" class="btn-add-cart-mini" onclick="quickAddToCart(<?= $sp['id_sanpham'] ?>)" title="Thêm vào giỏ hàng">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-4 shadow-sm">
                            <i class="bi bi-box-seam fa-3x text-muted mb-3"></i>
                            <h4>Không tìm thấy sản phẩm nào</h4>
                            <p class="text-muted">Vui lòng thử tìm kiếm với từ khóa khác hoặc bỏ các bộ lọc!</p>
                            <a href="index.php?action=sanpham" class="btn btn-warning rounded-pill px-4">Xem tất cả đồ nội thất</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- PHÂN TRANG -->
            <?php if ($total_pages > 1): ?>
                <nav class="my-5">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($current_page == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="index.php?action=sanpham&page=<?= $i ?>&id_loai=<?= $id_loai ?>&price_range=<?= $price_range ?>&sort=<?= $sort ?>&keyword=<?= urlencode($keyword ?? '') ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>
