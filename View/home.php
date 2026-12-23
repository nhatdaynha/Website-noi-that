<!-- HERO BANNER -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="hero-tag"><i class="bi bi-patch-check-fill me-2"></i> TINH HOA GỖ QUÝ CỔ TRUYỀN VIỆT NAM</span>
                <h1 class="hero-title">
                    Không Gian Đồ Gỗ Xưa & <br>
                    <span>Kỳ Vật Nội Thất Cổ</span>
                </h1>
                <p class="hero-lead">
                    Nơi hội tụ những bộ trường kỷ ngũ sơn, sập gụ tủ chè mai điểu, đồng hồ cây ODO Pháp và kỳ vật gỗ trắc, gỗ mun đục tay nguyên bản của các bậc nghệ nhân thế kỷ trước.
                </p>
                <div class="hero-actions">
                    <a href="index.php?action=sanpham" class="btn-royal-gold">
                        <i class="bi bi-box-seam me-2"></i> Khám Phá Đồ Mua Ngay
                    </a>
                    <a href="index.php?action=daugia" class="btn-royal-outline">
                        <i class="fa-solid fa-gavel text-warning me-2"></i> Vào Sàn Đấu Giá Trực Tuyến
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CAM KẾT / QUẢNG CÁO -->
<?php include 'View/quangcao.php'; ?>

<!-- 1. DANH MỤC NỘI THẤT CỔ ĐIỂN -->
<section class="section-pad" style="background: var(--bg-warm-light);">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Collections</span>
            <h2 class="section-title">Danh Mục Nội Thất Tuyển Chọn</h2>
            <div class="section-divider"></div>
            <p class="text-muted mt-2">Các tuyệt phẩm đồ gỗ được phân loại theo từng không gian kiến trúc truyền thống</p>
        </div>

        <div class="row g-3">
            <?php if (!empty($categories)): ?>
                <?php 
                $icons = [
                    1 => 'fa-couch',
                    2 => 'fa-layer-group',
                    3 => 'fa-clock',
                    4 => 'fa-dragon',
                    5 => 'fa-utensils',
                    6 => 'fa-bed'
                ];
                ?>
                <?php foreach ($categories as $cat): ?>
                    <?php $iconClass = $icons[$cat['id_loai']] ?? 'fa-cube'; ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="index.php?action=sanpham&id_loai=<?= $cat['id_loai'] ?>" class="category-card-clean text-decoration-none">
                            <div class="d-flex align-items-center gap-3">
                                <div class="category-icon-box">
                                    <i class="fas <?= $iconClass ?>"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="category-title-clean"><?= htmlspecialchars($cat['ten_loai']) ?></h4>
                                    <p class="category-desc-clean text-muted mb-0"><?= htmlspecialchars($cat['mo_ta']) ?></p>
                                </div>
                                <div class="category-arrow-clean">
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 2. NỘI THẤT MUA NGAY (CURATED BUY NOW ITEMS) -->
<section class="section-pad">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Direct Purchase</span>
            <h2 class="section-title">Đồ Nội Thất Gỗ Quý Bán Trực Tiếp</h2>
            <div class="section-divider"></div>
            <p class="text-muted mt-2">Sở hữu ngay với mức giá niêm yết rõ ràng - Miễn phí vận chuyển & lắp đặt tận phòng khách</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($sanpham_muangay)): ?>
                <?php foreach ($sanpham_muangay as $sp): ?>
                    <div class="col-lg-3 col-md-6">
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
                                        <span class="d-block text-muted small">Giá niêm yết:</span>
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
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="index.php?action=sanpham" class="btn-royal-gold">
                <i class="bi bi-box-seam me-1"></i> Xem Toàn Bộ Đồ Nội Thất Bán Trực Tiếp
            </a>
        </div>
    </div>
</section>

<!-- 3. BANNER CTA GIỚI THIỆU SÀN ĐẤU GIÁ (CHỈ TRUY CẬP KHI BẤM VÀO SÀN ĐẤU GIÁ) -->
<section class="py-5" style="background: linear-gradient(135deg, #1f1008 0%, #3e1f0e 100%); border-top: 3px solid var(--gold-accent); border-bottom: 3px solid var(--gold-accent); color: #ffffff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger px-3 py-2 text-uppercase mb-2" style="letter-spacing: 1.5px;">
                    <i class="fa-solid fa-gavel me-1"></i> Sàn Đấu Giá Độc Quyền
                </span>
                <h2 class="font-serif text-white mb-2">Bạn muốn tham gia đấu giá các kỳ vật đồ gỗ quý hiếm?</h2>
                <p class="text-light opacity-75 mb-0" style="max-width: 650px;">
                    Các phiên đấu giá trực tuyến được tổ chức riêng biệt tại chuyên mục <strong>Sàn Đấu Giá</strong> với cơ chế đếm ngược thời gian thực (Realtime Bidding), đảm bảo minh bạch, công bằng và bảo mật tuyệt đối.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <a href="index.php?action=daugia" class="btn btn-warning btn-lg px-4 py-3 rounded-pill fw-bold text-dark shadow">
                    <i class="fa-solid fa-gavel me-2"></i> Truy Cập Sàn Đấu Giá Ngay
                </a>
            </div>
        </div>
    </div>
</section>
