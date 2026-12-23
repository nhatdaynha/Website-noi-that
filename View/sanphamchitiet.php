<!-- ==============================================================================
     GIAO DIỆN CHI TIẾT SẢN PHẨM CAO CẤP (sanphamchitiet.php)
     Phong cách Đồ Gỗ Cổ & Luxury Wood Aesthetic theo yêu cầu người dùng
     ============================================================================== -->

<!-- BREADCRUMB -->
<div class="py-3" style="background: var(--bg-warm-light); border-bottom: 1px solid var(--border-wood);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0 small">
                <li class="breadcrumb-item"><a href="index.php" class="text-secondary"><i class="fas fa-home me-1"></i> Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="index.php?action=sanpham" class="text-secondary">Nội thất</a></li>
                <li class="breadcrumb-item"><a href="index.php?action=sanpham&id_loai=<?= $sp['id_loai'] ?>" class="text-secondary"><?= htmlspecialchars($sp['ten_loai']) ?></a></li>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($sp['ten_sanpham']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="antique-detail-wrapper py-5">
    <div class="container">
        <div class="row g-5">
            <!-- ================= CỘT TRÁI: HÌNH ẢNH & BỘ SƯU TẬP GÓC MÁY ================= -->
            <div class="col-lg-6">
                <div class="gallery-showcase-card">
                    <!-- Khung ảnh chính lớn -->
                    <div class="gallery-main-viewport" id="mainGalleryBox" onclick="openLightbox(currentActiveIndex)">
                        <span class="badge-sale-round">
                            <i class="fas fa-tag"></i> GIẢM GIÁ!
                        </span>
                        <button type="button" class="btn-zoom-circle" onclick="event.stopPropagation(); openLightbox(currentActiveIndex)" title="Phóng to ảnh full-size">
                            <i class="fas fa-search-plus"></i>
                        </button>
                        <img id="mainProductView" src="<?= htmlspecialchars($gallery_items[0]['full']) ?>" alt="<?= htmlspecialchars($sp['ten_sanpham']) ?>">
                    </div>

                    <!-- Lưới ảnh thu nhỏ (Thumbnails Grid - Giống hệt ảnh 1) -->
                    <?php if (count($gallery_items) > 1): ?>
                        <div class="gallery-thumbs-grid" id="galleryThumbsGrid">
                            <?php foreach ($gallery_items as $idx => $item): ?>
                                <div class="thumb-cell <?= ($idx === 0) ? 'active-thumb' : '' ?>" 
                                     data-index="<?= $idx ?>" 
                                     onclick="switchGalleryPhoto(<?= $idx ?>, '<?= htmlspecialchars($item['full']) ?>', '<?= htmlspecialchars($item['title']) ?>')">
                                    <img src="<?= htmlspecialchars($item['thumb']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Cam kết chất lượng mộc & Vận chuyển -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mt-4" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #fdf6e9; color: var(--gold-dark); font-size: 1.25rem;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h6 class="font-serif fw-bold text-dark m-0">Cam Kết Chất Lượng Đồ Gỗ Quý</h6>
                            <span class="text-muted small">Kiểm định mộc cổ truyền & Bảo hành trọn đời</span>
                        </div>
                    </div>
                    <ul class="list-unstyled m-0 small text-muted">
                        <li class="mb-2"><i class="fas fa-truck text-warning me-2"></i> Giao hàng toàn quốc bằng xe tải có bọc xốp 3 lớp chống va đập.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Kiểm tra đồ gỗ tại nhà ưng ý mộc mới thanh toán tiền.</li>
                        <li><i class="fas fa-gem text-warning me-2"></i> Chất gỗ chuẩn 100% không rác, bảo hành chống mối mọt trọn đời.</li>
                    </ul>
                </div>
            </div>

            <!-- ================= CỘT PHẢI: THÔNG SỐ, GIÁ BÁN & VIDEO ================= -->
            <div class="col-lg-6">
                <!-- Tiêu đề sản phẩm -->
                <h1 class="antique-title-serif"><?= htmlspecialchars($sp['ten_sanpham']) ?></h1>
                
                <!-- Mã sản phẩm & Trạng thái -->
                <div class="product-sku-code d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        Mã sản phẩm: <strong class="text-dark"><?= 2800 + $sp['id_sanpham'] ?></strong>
                        <span class="mx-2">|</span>
                        <a href="#khuVucBinhLuan" class="text-decoration-none">
                            <span class="text-warning fw-bold">
                                <i class="fas fa-star"></i> <?= number_format($thongke_danhgia['avg'] ?? 5.0, 1) ?>/5
                            </span>
                            <span class="text-muted small">(<?= (int)($thongke_danhgia['total'] ?? 0) ?> đánh giá)</span>
                        </a>
                    </span>
                    <span class="small">
                        <i class="fas fa-eye text-warning me-1"></i> <?= $sp['luot_xem'] ?> lượt xem
                        <span class="mx-2">|</span>
                        <?= ($sp['so_luong_ton'] > 0) ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Còn hàng</span>' : '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Hết hàng</span>' ?>
                    </span>
                </div>

                <!-- Khối giá bán (Gạch ngang & Giá nổi bật - Giống hệt ảnh 1) -->
                <div class="antique-price-row">
                    <?php if ($gia_goc > $sp['gia_ban']): ?>
                        <span class="price-strike"><?= number_format($gia_goc, 0, ',', '.') ?> đ</span>
                    <?php endif; ?>
                    <span class="price-highlight"><?= number_format($sp['gia_ban'], 0, ',', '.') ?> đ</span>
                </div>

                <!-- BẢNG ĐIỂM THÔNG SỐ (BULLET SPECIFICATIONS - Giống hệt ảnh 1) -->
                <div class="specs-bullet-card">
                    <ul>
                        <li>
                            <strong>Bộ sản phẩm gồm:</strong> 
                            <?php if (strpos(mb_strtolower($sp['ten_sanpham']), 'trường kỷ') !== false): ?>
                                03 sản phẩm (bao gồm 02 ghế dài và 01 bàn).
                            <?php else: ?>
                                01 bộ sản phẩm hoàn chỉnh nguyên mộc nghệ nhân.
                            <?php endif; ?>
                        </li>
                        <li>
                            <strong>Kích thước:</strong>
                            <div class="specs-sub-dimension mt-1"><?= nl2br(htmlspecialchars($sp['kich_thuoc'] ?? 'Theo quy chuẩn nghệ nhân')) ?></div>
                        </li>
                        <li>
                            <strong>Chất liệu:</strong> <?= htmlspecialchars($sp['chat_lieu'] ?? 'Gỗ quý tự nhiên') ?>
                        </li>
                        <li>
                            <strong>Tình trạng / Năm sản xuất:</strong> 
                            <?= htmlspecialchars(!empty($sp['tinh_trang']) ? $sp['tinh_trang'] : 'Mới / Tinh tuyển') ?>
                        </li>
                        <?php if (!empty($sp['xuat_xu'])): ?>
                            <li>
                                <strong>Xuất xứ & Niên đại:</strong> 
                                <?= htmlspecialchars($sp['xuat_xu']) ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- VIDEO SẢN PHẨM (YOUTUBE EMBED / PREVIEW - Giống hệt ảnh 1) -->
                <div class="product-video-section">
                    <div class="product-video-title">
                        <i class="fab fa-youtube text-danger fs-5"></i> Video sản phẩm:
                    </div>
                    <div class="product-video-preview" onclick="openVideoModal()">
                        <img src="<?= htmlspecialchars($video_cover) ?>" alt="Video Giới Thiệu <?= htmlspecialchars($sp['ten_sanpham']) ?>">
                        <div class="video-banner-tag">
                            <i class="fab fa-youtube text-danger"></i> Đồ Gỗ Nghệ Nhân
                        </div>
                        <div class="video-play-overlay">
                            <i class="fas fa-play" style="margin-left: 4px;"></i>
                        </div>
                    </div>
                </div>

                <!-- FORM ĐẶT MUA & GIỎ HÀNG -->
                <?php if ($sp['so_luong_ton'] > 0): ?>
                    <form action="index.php?action=cart&act=add" method="POST" class="mt-4">
                        <input type="hidden" name="id_sanpham" value="<?= $sp['id_sanpham'] ?>">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <!-- Bộ chọn số lượng -->
                            <div class="qty-stepper-box">
                                <button type="button" class="qty-stepper-btn" onclick="changeQty(-1)">-</button>
                                <input type="number" id="productQtyInput" name="soluong" class="qty-stepper-input" value="1" min="1" max="<?= $sp['so_luong_ton'] ?>" readonly>
                                <button type="button" class="qty-stepper-btn" onclick="changeQty(1)">+</button>
                            </div>

                            <!-- Nút Thêm giỏ hàng -->
                            <button type="submit" class="btn-add-cart-wood">
                                <i class="fas fa-cart-plus"></i> THÊM VÀO GIỎ HÀNG
                            </button>

                            <!-- Nút Mua ngay -->
                            <a href="index.php?action=cart&act=buy_now&id=<?= $sp['id_sanpham'] ?>" class="btn-buy-now-wood">
                                <i class="fas fa-bolt"></i> MUA NGAY
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary rounded-4 text-center mt-4">
                        <i class="fas fa-clock me-1"></i> Tác phẩm này hiện đã có khách đặt. Quý khách vui lòng liên hệ nghệ nhân để làm mộc tương tự!
                    </div>
                <?php endif; ?>

                <!-- Dải tư vấn hotline trực tiếp -->
                <div class="consult-hotline-strip">
                    <div>
                        <span class="d-block small text-muted">Tư vấn thẩm định & xem mộc trực tiếp qua video:</span>
                        <strong class="text-danger fs-5"><i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($store_info['hotline']) ?></strong>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="tel:<?= preg_replace('/[^0-9]/', '', $store_info['hotline']) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                            <i class="fas fa-phone me-1"></i> Gọi ngay
                        </a>
                        <a href="https://zalo.me/<?= preg_replace('/[^0-9]/', '', $store_info['hotline']) ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" style="background: #0068ff; border-color: #0068ff;">
                            <i class="fas fa-comment-dots me-1"></i> Chat Zalo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= HỆ THỐNG TABS MÔ TẢ CHI TIẾT (GIỐNG HỆT ẢNH 2, 3, 4) ================= -->
        <div class="antique-tabs-container">
            <!-- Thanh chọn Tab -->
            <ul class="nav nav-tabs antique-nav-tabs" id="antiqueProductTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-mota-btn" data-bs-toggle="tab" data-bs-target="#tab-mota" type="button" role="tab">
                        MÔ TẢ
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-thongso-btn" data-bs-toggle="tab" data-bs-target="#tab-thongso" type="button" role="tab">
                        THÔNG SỐ & MỘC CỔ
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-phongthuy-btn" data-bs-toggle="tab" data-bs-target="#tab-phongthuy" type="button" role="tab">
                        Ý NGHĨA PHONG THỦY
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-baohanh-btn" data-bs-toggle="tab" data-bs-target="#tab-baohanh" type="button" role="tab">
                        BẢO HÀNH & VẬN CHUYỂN
                    </button>
                </li>
            </ul>

            <!-- Nội dung từng Tab -->
            <div class="tab-content" id="antiqueProductTabsContent">
                <!-- TAB 1: MÔ TẢ (GIỐNG HỆT ẢNH 2, 3, 4) -->
                <div class="tab-pane fade show active antique-tab-body" id="tab-mota" role="tabpanel">
                    <!-- TIÊU ĐỀ SECTION 1 -->
                    <h3 class="story-header-title">THÔNG TIN <?= mb_strtoupper($sp['ten_sanpham']) ?> GỖ QUÝ</h3>

                    <!-- Tóm tắt Bullet Points -->
                    <div class="specs-bullet-card mb-4" style="background: #faf7f2;">
                        <ul>
                            <li>
                                <strong>Bộ sản phẩm gồm:</strong> 
                                <?php if (strpos(mb_strtolower($sp['ten_sanpham']), 'trường kỷ') !== false): ?>
                                    03 sản phẩm (bao gồm 02 ghế dài và 01 bàn).
                                <?php else: ?>
                                    01 bộ sản phẩm hoàn chỉnh nguyên mộc.
                                <?php endif; ?>
                            </li>
                            <li>
                                <strong>Kích thước:</strong>
                                <div class="specs-sub-dimension mt-1"><?= nl2br(htmlspecialchars($sp['kich_thuoc'] ?? 'Theo quy chuẩn nghệ nhân')) ?></div>
                            </li>
                            <li>
                                <strong>Chất liệu:</strong> <?= htmlspecialchars($sp['chat_lieu'] ?? 'Gỗ gụ') ?>
                            </li>
                            <li>
                                <strong>Năm sản xuất:</strong> <?= htmlspecialchars(!empty($sp['tinh_trang']) ? $sp['tinh_trang'] : 'Mới / Tinh tuyển') ?>
                            </li>
                        </ul>
                    </div>

                    <!-- Bài viết phân tích phong cách kiểu dáng -->
                    <p class="story-paragraph">
                        Với kích thước đại to cao, kết hợp hoàn hảo giữa phong cách móc mỏ và con tiện, lô tựa ghế được đục tích <strong>"cổ đồ"</strong> nên bộ ghế được lấy tên là <strong>trường kỷ đại – tích cổ đồ</strong>.
                    </p>
                    <p class="story-paragraph">
                        Bàn được đóng theo hình chữ nhật to và dài (dài 1m50 – rộng 69cm) có thể thoải mái tiếp khách, uống trà, đặt mâm cỗ trên đó. Dưới gầm bàn được chúng tôi làm thêm sàn ghế rất tiện dụng dùng để chứa hộp trà, thuốc lá, khăn lau bàn,...
                    </p>

                    <!-- HÌNH ẢNH 1: TẠI CƠ SỞ (GIỐNG ẢNH 2) -->
                    <h4 class="story-gallery-center-title">Hình ảnh bộ <?= mb_strtolower($sp['ten_sanpham']) ?> tại cơ sở:</h4>
                    <div class="story-photo-card" onclick="openLightbox(0)">
                        <img src="<?= htmlspecialchars($gallery_items[0]['full']) ?>" alt="Hình ảnh bộ trường kỷ đại tích cổ đồ tại cơ sở">
                        <div class="story-photo-caption">Hình ảnh bộ <?= mb_strtolower($sp['ten_sanpham']) ?> chụp thực tế tại showroom cơ sở</div>
                    </div>

                    <!-- SECTION 2: Ý NGHĨA CỦA NHỮNG HÌNH TƯỢNG (GIỐNG ẢNH 3 & 4) -->
                    <h4 class="story-header-meaning">Ý NGHĨA CỦA NHỮNG HÌNH TƯỢNG TRÊN BỘ <?= mb_strtoupper($sp['ten_sanpham']) ?></h4>
                    <p class="story-paragraph">
                        Hình tượng <strong>"cổ đồ"</strong> có ý nghĩa mang lại cuộc sống an lạc và sự thịnh vượng cho gia chủ. Cái tên cổ đồ còn thể hiện đây là một món đồ cổ, những món đồ mà cha ông ta thời xưa dùng để chơi. Những lúc thiên hạ thái bình là lúc người dân được sống cuộc sống bình an, không tranh chấp danh lợi. Những món đồ đó thể hiện được ý nghĩa về cuộc sống.
                    </p>
                    <p class="story-paragraph">
                        Bộ trường kỷ đại được chế tác trên chất liệu gỗ gụ bền đẹp, chắc chắn. Loại gỗ có giá trị lâu dài về kinh tế lẫn nghệ thuật.
                    </p>

                    <!-- HÌNH ẢNH 2: TẠI XƯỞNG MỘC (GIỐNG ẢNH 3) -->
                    <div class="story-photo-card" onclick="openLightbox(1)">
                        <img src="Content/imagetourdien/truong_ky_co_do_xuong.jpg" alt="Bàn ghế trường kỷ đại tại xưởng mộc">
                        <div class="story-photo-caption">Bàn ghế trường kỷ đại tại xưởng mộc nghệ nhân</div>
                    </div>

                    <!-- ĐÁNH GIÁ ĐỤC CHẠM & CHÂN GHẾ (GIỐNG ẢNH 3) -->
                    <p class="story-paragraph">
                        <strong>Bộ trường kỷ cổ đồ đại</strong> với những chi tiết nhỏ được chúng tôi hoàn thiện kỹ, tỉ mỉ nhất, với nét đục sắc nét nhất. <strong>Chân ghế vuông 12cm</strong>, đục lấy nền sâu 3mm, gồm các họa tiết nhỏ đục dắt với nhau.
                    </p>

                    <!-- QUOTE BLOCK (GIỐNG ẢNH 3) -->
                    <div class="story-quote-block">
                        &gt; Tham khảo: <a href="index.php?action=sanpham" class="text-danger fw-bold text-decoration-none">bộ ghế trường kỷ cổ đồ</a>
                    </div>

                    <!-- HÌNH ẢNH 3: ĐOẢN GHẾ CHÍNH DIỆN (GIỐNG ẢNH 4) -->
                    <div class="story-photo-card" onclick="openLightbox(2)">
                        <img src="Content/imagetourdien/truong_ky_co_do_doan.jpg" alt="Bàn ghế trường kỷ đại - Đoản ghế dài chính diện">
                        <div class="story-photo-caption">Bàn ghế trường kỷ đại - Đoản ghế dài chạm tích cổ đồ</div>
                    </div>

                    <!-- LƯ ĐỒNG, LỌ HOA, DƠI NGẬM CHỮ THỌ (GIỐNG ẢNH 4) -->
                    <p class="story-paragraph">
                        Bên cạnh tích cổ đồ chúng tôi còn chạm khắc những hình tượng lư đồng, lọ hoa.. ý chỉ sự thanh nhàn, ngắm hoa chơi cây. Đời sống tâm linh tụng kinh niệm phật, vô tư sự đời.
                    </p>
                    <p class="story-paragraph">
                        Phần riễu bàn và ghế được làm với hình tượng <strong>dơi ngậm chữ thọ</strong> có ý nghĩa cho tiền tài và sự may mắn.
                    </p>
                    <p class="story-paragraph">
                        Bộ ghế được làm theo phong cách Huế nên cùng thường được gọi là <strong>Trường kỷ Huế cổ đồ</strong>.
                    </p>

                    <!-- HÌNH ẢNH 4: CHI TIẾT TỰA ĐỤC CHẠM -->
                    <div class="story-photo-card" onclick="openLightbox(3)">
                        <img src="Content/imagetourdien/truong_ky_co_do_tua.jpg" alt="Chi tiết lô tựa tam cấp đục tích cổ đồ">
                        <div class="story-photo-caption">Chi tiết lô tựa tam cấp và nét đục tích cổ đồ tinh xảo</div>
                    </div>

                    <!-- Nội dung mô tả tùy biến từ Admin nếu có -->
                    <?php if (!empty($sp['mo_ta'])): ?>
                        <div class="p-4 rounded-4 mt-4" style="background: #fdfbf7; border: 1px solid var(--border-wood);">
                            <h5 class="font-serif fw-bold text-dark mb-2"><i class="fas fa-feather-alt text-warning me-2"></i> Ghi Chú Giám Định Từ Nghệ Nhân:</h5>
                            <div class="text-muted" style="line-height: 1.8;">
                                <?= nl2br(htmlspecialchars($sp['mo_ta'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: THÔNG SỐ & MỘC CỔ -->
                <div class="tab-pane fade antique-tab-body" id="tab-thongso" role="tabpanel">
                    <h4 class="font-serif text-dark mb-3"><i class="fas fa-ruler-combined text-warning me-2"></i> Thông Số Kỹ Thuật Chi Tiết</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th class="bg-light" style="width: 30%;">Tên tác phẩm:</th>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($sp['ten_sanpham']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Danh mục phân loại:</th>
                                    <td><?= htmlspecialchars($sp['ten_loai']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Chất liệu gỗ:</th>
                                    <td class="fw-bold text-danger"><?= nl2br(htmlspecialchars($sp['chat_lieu'])) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Kích thước chi tiết:</th>
                                    <td><?= nl2br(htmlspecialchars($sp['kich_thuoc'])) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Tình trạng bảo tồn & vecni:</th>
                                    <td><span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i><?= nl2br(htmlspecialchars($sp['tinh_trang'])) ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Xuất xứ & Niên đại:</th>
                                    <td><?= nl2br(htmlspecialchars($sp['xuat_xu'])) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Kết cấu mộng:</th>
                                    <td>Mộng thủ công thắt mòi truyền thống 100%, có thể tháo rời bảo trì dễ dàng</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Quy cách hoàn thiện:</th>
                                    <td>Đánh vecni thủ công mỏng mịn, lên ten đồng tự nhiên, không độc hại</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: Ý NGHĨA PHONG THỦY -->
                <div class="tab-pane fade antique-tab-body" id="tab-phongthuy" role="tabpanel">
                    <h4 class="font-serif text-dark mb-3"><i class="fas fa-yin-yang text-warning me-2"></i> Giá Trị Phong Thủy & Cách Kê Phòng Khách</h4>
                    <p class="story-paragraph">
                        Bộ bàn ghế Trường Kỷ là một trong những món nội thất mang trường năng lượng tĩnh và thanh nhã nhất của người Việt. Kê một bộ trường kỷ trong phòng khách không chỉ là thú chơi tao nhã mà còn là nơi lưu giữ gia phong:
                    </p>
                    <ul class="story-paragraph">
                        <li><strong>Tích Cổ Đồ:</strong> Tranh cổ đồ gồm đỉnh hương, bình hoa, sách cuốn đại diện cho tri thức, trí tuệ và sự bình an, cầu cho con cháu học hành đỗ đạt, gia đạo hưng thịnh.</li>
                        <li><strong>Dơi Ngậm Chữ Thọ (Ngũ Phúc Lâm Môn):</strong> Con dơi trong âm Hán Việt đồng âm với chữ "Phúc", hình tượng dơi ngậm đồng tiền cổ hoặc chữ Thọ tượng trưng cho phúc lộc và sự trường thọ vẹn toàn.</li>
                        <li><strong>Vị trí kê chuẩn:</strong> Kê đoản dài quay lưng vào bức tường vững chãi, mặt hướng ra cửa chính nghênh đón vượng khí, đoản ghế đối xứng tạo thế cân bằng âm dương cho ngôi nhà.</li>
                    </ul>
                </div>

                <!-- TAB 4: BẢO HÀNH & VẬN CHUYỂN -->
                <div class="tab-pane fade antique-tab-body" id="tab-baohanh" role="tabpanel">
                    <h4 class="font-serif text-dark mb-3"><i class="fas fa-truck-moving text-warning me-2"></i> Quy Trình Đóng Gói & Bảo Hành Trọn Đời</h4>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4" style="background: #fdfbf7; border: 1px solid var(--border-wood);">
                                <h6 class="fw-bold text-dark"><i class="fas fa-box text-warning me-2"></i> Đóng gói & Vận chuyển:</h6>
                                <p class="small text-muted m-0" style="line-height: 1.8;">
                                    Tác phẩm được bọc 3 lớp bảo vệ chuyên dụng: Lớp màng co PE chống bụi nước, lớp xốp nổ giảm chấn 10mm và chăn dạ bao quanh các góc đục chạm. Vận chuyển thẳng bằng xe tải riêng của cơ sở tới tận phòng khách gia đình quý khách.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4" style="background: #fdfbf7; border: 1px solid var(--border-wood);">
                                <h6 class="fw-bold text-dark"><i class="fas fa-award text-success me-2"></i> Cam kết bảo hành:</h6>
                                <p class="small text-muted m-0" style="line-height: 1.8;">
                                    Bảo hành chất lượng cốt gỗ chuẩn trọn đời. Cam kết không mối mọt, không nứt toác do thời tiết. Khách hàng được quyền kiểm tra mộc thực tế, đúng chất gỗ mới tiến hành thanh toán tiền.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= HỆ THỐNG ĐÁNH GIÁ & BÌNH LUẬN SẢN PHẨM (CHUẨN WEBSITE THỰC TẾ) ================= -->
        <div class="my-5 pt-4" id="khuVucBinhLuan">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                <!-- Header khu vực đánh giá -->
                <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: linear-gradient(135deg, #2b1810 0%, #3d2317 100%); color: #fff;">
                    <div>
                        <h4 class="font-serif fw-bold m-0 text-warning">
                            <i class="fas fa-comments me-2"></i> Đánh Giá & Bình Luận Thực Tế Từ Khách Hàng
                        </h4>
                        <p class="small text-white-50 m-0 mt-1">
                            Chia sẻ cảm nhận thực tế về chất gỗ, kỹ thuật đục chạm và dịch vụ bàn giao của Mộc Cổ Xưa
                        </p>
                    </div>
                    <?php if (!empty($is_admin_viewer)): ?>
                        <a href="Admin2/index.php?action=binhluan&id_sanpham=<?= $sp['id_sanpham'] ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                            <i class="fas fa-user-shield me-1"></i> Quản Trị Bình Luận Trong Admin
                        </a>
                    <?php endif; ?>
                </div>

                <div class="p-4 p-lg-5">
                    <!-- Thông báo Flash -->
                    <?php if (!empty($_SESSION['flash_comment_msg'])): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['flash_comment_msg']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['flash_comment_msg']); ?>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['flash_comment_err'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?= htmlspecialchars($_SESSION['flash_comment_err']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['flash_comment_err']); ?>
                    <?php endif; ?>

                    <!-- TỔNG QUAN ĐIỂM ĐÁNH GIÁ & FORM GỬI BÌNH LUẬN -->
                    <div class="row g-4 align-items-stretch mb-5">
                        <!-- Cột trái: Điểm trung bình & Thanh phần trăm 5 sao -> 1 sao -->
                        <div class="col-lg-5">
                            <div class="h-100 p-4 rounded-4 d-flex flex-column justify-content-between" style="background: #fdfaf5; border: 1px solid #eadbc8;">
                                <div class="row align-items-center g-3">
                                    <div class="col-sm-5 text-center border-end" style="border-color: #eadbc8 !important;">
                                        <div class="display-4 fw-bold" style="color: #8b4513;">
                                            <?= number_format($thongke_danhgia['avg'] ?? 5.0, 1) ?><span class="fs-5 text-muted">/5</span>
                                        </div>
                                        <div class="text-warning my-1 fs-5">
                                            <?php
                                            $avgRound = round($thongke_danhgia['avg'] ?? 5);
                                            for ($s = 1; $s <= 5; $s++):
                                            ?>
                                                <i class="<?= ($s <= $avgRound) ? 'fas' : 'far' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="small text-muted fw-semibold">
                                            <?= (int)($thongke_danhgia['total'] ?? 0) ?> đánh giá xác thực
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <?php for ($s = 5; $s >= 1; $s--):
                                            $cntStar = $thongke_danhgia['breakdown'][$s] ?? 0;
                                            $pctStar = $thongke_danhgia['percentages'][$s] ?? 0;
                                        ?>
                                            <div class="d-flex align-items-center gap-2 mb-2 small">
                                                <span class="fw-bold text-dark" style="min-width: 44px;"><?= $s ?> <i class="fas fa-star text-warning"></i></span>
                                                <div class="progress flex-grow-1" style="height: 8px; background: #eddcc4;">
                                                    <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pctStar ?>%"></div>
                                                </div>
                                                <span class="text-muted" style="min-width: 28px; text-align: right;"><?= $cntStar ?></span>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <!-- Bộ lọc theo số sao -->
                                <div class="mt-4 pt-3 border-top" style="border-color: #eadbc8 !important;">
                                    <div class="small fw-bold text-muted mb-2"><i class="fas fa-filter me-1"></i> Lọc đánh giá theo số sao:</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>#khuVucBinhLuan"
                                           class="btn btn-sm rounded-pill px-3 <?= ($star_filter === 0) ? 'btn-dark fw-bold' : 'btn-outline-secondary' ?>">
                                            Tất cả (<?= (int)($thongke_danhgia['total'] ?? 0) ?>)
                                        </a>
                                        <?php for ($s = 5; $s >= 1; $s--): ?>
                                            <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&star_filter=<?= $s ?>#khuVucBinhLuan"
                                               class="btn btn-sm rounded-pill px-3 <?= ($star_filter === $s) ? 'btn-warning fw-bold text-dark' : 'btn-outline-secondary' ?>">
                                                <?= $s ?> Sao (<?= (int)($thongke_danhgia['breakdown'][$s] ?? 0) ?>)
                                            </a>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cột phải: Form viết đánh giá & bình luận -->
                        <div class="col-lg-7">
                            <div class="h-100 p-4 rounded-4" style="background: #fffdf9; border: 1px solid #eadbc8;">
                                <?php if ($current_user_id > 0 || !empty($is_admin_viewer)): ?>
                                    <h5 class="font-serif fw-bold text-dark mb-3">
                                        <i class="fas fa-pen-nib text-warning me-2"></i> Gửi Nhận Xét Của Bạn Về Tác Phẩm Này
                                    </h5>
                                    <form action="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=gui_binhluan" method="POST">
                                        <!-- Chọn mức sao -->
                                        <div class="mb-3 d-flex flex-wrap align-items-center gap-3">
                                            <span class="small fw-bold text-dark">Mức độ hài lòng:</span>
                                            <input type="hidden" name="so_sao" id="ratingStarInput" value="5">
                                            <div class="d-inline-flex align-items-center gap-1 fs-4" id="interactiveStars" style="cursor: pointer;">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star text-warning star-pick-icon" data-val="<?= $i ?>" onclick="selectRatingStar(<?= $i ?>)"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span id="ratingStarLabel" class="badge bg-warning-subtle text-dark border border-warning px-3 py-1">
                                                5 Sao - Tuyệt vời / Đáng sưu tầm
                                            </span>
                                        </div>

                                        <!-- Gợi ý nhận xét nhanh như các sàn TMĐT -->
                                        <div class="mb-3">
                                            <span class="small text-muted d-block mb-1">Gợi ý nhận xét nhanh:</span>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php
                                                $quickTags = [
                                                    'Chất gỗ chuẩn đẹp, vân tự nhiên',
                                                    'Đục chạm kênh bong rất sắc nét',
                                                    'Mộng thắt chắc chắn, vecni mịn',
                                                    'Đóng gói 3 lớp cẩn thận, giao đúng hẹn'
                                                ];
                                                foreach ($quickTags as $qt):
                                                ?>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill py-0 px-2 small"
                                                            onclick="appendQuickReviewTag('<?= htmlspecialchars($qt, ENT_QUOTES) ?>')">
                                                        + <?= htmlspecialchars($qt) ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <textarea name="noi_dung" id="reviewContentTextarea" rows="3" class="form-control rounded-3"
                                                      placeholder="Mời bạn chia sẻ cảm nhận về chất liệu gỗ, đường nét chạm khắc hoặc đặt câu hỏi cho nghệ nhân Mộc Cổ Xưa..." required></textarea>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="small text-muted">
                                                <i class="fas fa-user-check text-success me-1"></i>
                                                Đăng dưới tên: <strong><?= htmlspecialchars($_SESSION['ten_khachhang'] ?? ($_SESSION['admin_name'] ?? 'Quản Trị Viên')) ?></strong>
                                            </span>
                                            <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4">
                                                <i class="fas fa-paper-plane me-1"></i> Gửi Đánh Giá
                                            </button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <div class="h-100 d-flex flex-column justify-content-center align-items-center text-center py-4">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #fdf3e1; color: #b8860b; font-size: 1.5rem;">
                                            <i class="fas fa-user-lock"></i>
                                        </div>
                                        <h5 class="font-serif fw-bold text-dark">Đăng Nhập Để Đánh Giá & Bình Luận</h5>
                                        <p class="text-muted small mb-3" style="max-width: 420px;">
                                            Vui lòng đăng nhập tài khoản thành viên để gửi đánh giá sao, đặt câu hỏi thẩm định hoặc nhận phản hồi trực tiếp từ nghệ nhân Mộc Cổ Xưa.
                                        </p>
                                        <div class="d-flex gap-2">
                                            <a href="index.php?action=dangnhap" class="btn btn-warning fw-bold rounded-pill px-4">
                                                <i class="fas fa-sign-in-alt me-1"></i> Đăng Nhập Ngay
                                            </a>
                                            <a href="index.php?action=dangky" class="btn btn-outline-dark rounded-pill px-4">
                                                Đăng Ký Thành Viên
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- DANH SÁCH BÌNH LUẬN CỦA KHÁCH HÀNG -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h5 class="font-serif fw-bold text-dark m-0">
                            Danh Sách Nhận Xét (<?= count($danhsach_binhluan) ?>)
                        </h5>
                        <?php if ($star_filter > 0): ?>
                            <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>#khuVucBinhLuan" class="small text-danger text-decoration-none fw-bold">
                                <i class="fas fa-times-circle me-1"></i> Xóa bộ lọc <?= $star_filter ?> sao
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($danhsach_binhluan)): ?>
                        <div class="text-center py-5 rounded-4" style="background: #fcfaf7; border: 1px dashed #d9c6b0;">
                            <i class="far fa-comment-dots fa-3x text-muted mb-3"></i>
                            <h6 class="fw-bold text-dark">Chưa có bình luận nào ở mục này</h6>
                            <p class="small text-muted m-0">Hãy là người đầu tiên để lại đánh giá cho tác phẩm nội thất này!</p>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-4">
                            <?php foreach ($danhsach_binhluan as $bl):
                                $isOwner = ($current_user_id > 0 && (int)$bl['id_khachhang'] === $current_user_id);
                                $initial = mb_strtoupper(mb_substr(trim($bl['ten_khachhang'] ?? 'K'), 0, 1));
                                $statusBl = (int)($bl['trang_thai'] ?? 1);
                            ?>
                                <div class="p-4 rounded-4 position-relative" style="background: <?= ($statusBl === 1) ? '#fffdfa' : '#fff5f5' ?>; border: 1px solid <?= ($statusBl === 1) ? '#eadbc8' : '#f5c2c7' ?>;">
                                    <!-- Đầu bình luận: Avatar, Tên, Huy hiệu Đã mua hàng, Số sao, Ngày giờ -->
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                                                 style="width: 46px; height: 46px; background: linear-gradient(135deg, #8b4513, #b8860b); font-size: 1.1rem;">
                                                <?= htmlspecialchars($initial) ?>
                                            </div>
                                            <div>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <strong class="text-dark fs-6"><?= htmlspecialchars($bl['ten_khachhang']) ?></strong>
                                                    <?php if ((int)($bl['vai_tro'] ?? 0) === 1): ?>
                                                        <span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i>Quản Trị Viên</span>
                                                    <?php elseif ((int)($bl['da_mua_hang'] ?? 0) === 1): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                            <i class="fas fa-check-circle me-1"></i>Đã mua hàng tại Mộc Cổ Xưa
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-secondary border">Khách hàng quan tâm</span>
                                                    <?php endif; ?>

                                                    <?php if ($statusBl !== 1): ?>
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-eye-slash me-1"></i>Đang ẩn (Chỉ bạn & Admin nhìn thấy)
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 mt-1">
                                                    <span class="text-warning small">
                                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                                            <i class="<?= ($s <= (int)$bl['so_sao']) ? 'fas' : 'far' ?> fa-star"></i>
                                                        <?php endfor; ?>
                                                    </span>
                                                    <span class="text-muted small">• <i class="far fa-clock me-1"></i><?= date('d/m/Y H:i', strtotime($bl['ngay_binhluan'])) ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Nút tương tác (Hữu ích / Sửa / Xóa / Quyền Admin) -->
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=like_binhluan&id_bl=<?= $bl['id_binhluan'] ?>"
                                               class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                                <i class="far fa-thumbs-up me-1"></i> Hữu ích (<?= (int)($bl['huu_ich'] ?? 0) ?>)
                                            </a>

                                            <?php if ($isOwner): ?>
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                                        onclick="toggleEditCommentBox(<?= $bl['id_binhluan'] ?>)">
                                                    <i class="fas fa-edit me-1"></i> Sửa
                                                </button>
                                            <?php endif; ?>

                                            <?php if (!empty($is_admin_viewer)): ?>
                                                <button type="button" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold"
                                                        onclick="toggleAdminReplyBox(<?= $bl['id_binhluan'] ?>)">
                                                    <i class="fas fa-reply me-1"></i> Phản hồi QTV
                                                </button>
                                                <?php if ($statusBl === 1): ?>
                                                    <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=admin_toggle_status&id_bl=<?= $bl['id_binhluan'] ?>&status=0"
                                                       class="btn btn-outline-dark btn-sm rounded-pill px-3" title="Ẩn bình luận này khỏi khách hàng">
                                                        <i class="fas fa-eye-slash me-1"></i> Ẩn
                                                    </a>
                                                <?php else: ?>
                                                    <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=admin_toggle_status&id_bl=<?= $bl['id_binhluan'] ?>&status=1"
                                                       class="btn btn-outline-success btn-sm rounded-pill px-3" title="Hiển thị lại bình luận">
                                                        <i class="fas fa-eye me-1"></i> Hiện
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if ($isOwner || !empty($is_admin_viewer)): ?>
                                                <a href="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=xoa_binhluan&id_bl=<?= $bl['id_binhluan'] ?>"
                                                   class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa bình luận này?');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Nội dung bình luận -->
                                    <div class="mt-2 text-dark" style="line-height: 1.7; padding-left: 58px;">
                                        <?= nl2br(htmlspecialchars($bl['noi_dung'])) ?>
                                    </div>

                                    <!-- Form khách tự sửa bình luận của mình (Ẩn mặc định) -->
                                    <?php if ($isOwner): ?>
                                        <div id="editCommentBox_<?= $bl['id_binhluan'] ?>" class="mt-3 p-3 rounded-3 bg-light border d-none" style="margin-left: 58px;">
                                            <form action="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=sua_binhluan" method="POST">
                                                <input type="hidden" name="id_binhluan" value="<?= $bl['id_binhluan'] ?>">
                                                <div class="mb-2 d-flex align-items-center gap-2">
                                                    <label class="small fw-bold">Số sao:</label>
                                                    <select name="so_sao" class="form-select form-select-sm" style="width: 140px;">
                                                        <?php for ($s = 5; $s >= 1; $s--): ?>
                                                            <option value="<?= $s ?>" <?= ((int)$bl['so_sao'] === $s) ? 'selected' : '' ?>><?= $s ?> Sao</option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <textarea name="noi_dung" rows="2" class="form-control form-control-sm" required><?= htmlspecialchars($bl['noi_dung']) ?></textarea>
                                                </div>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditCommentBox(<?= $bl['id_binhluan'] ?>)">Hủy</button>
                                                    <button type="submit" class="btn btn-sm btn-primary fw-bold">Lưu thay đổi</button>
                                                </div>
                                            </form>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Phản hồi chính thức từ Ban Quản Trị Mộc Cổ Xưa (Nếu có) -->
                                    <?php if (!empty($bl['phan_hoi_admin'])): ?>
                                        <div class="mt-3 p-3 rounded-3" style="margin-left: 58px; background: #fdf6e9; border-left: 4px solid #d4af37;">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-dark text-warning"><i class="fas fa-shield-alt me-1"></i>Phản Hồi Từ Ban Quản Trị Mộc Cổ Xưa</span>
                                                    <?php if (!empty($bl['ngay_phan_hoi'])): ?>
                                                        <span class="text-muted small"><?= date('d/m/Y H:i', strtotime($bl['ngay_phan_hoi'])) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="text-dark small" style="line-height: 1.65;">
                                                <?= nl2br(htmlspecialchars($bl['phan_hoi_admin'])) ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Khung Phản hồi dành riêng cho Admin ngay trên trang sản phẩm (Ẩn mặc định) -->
                                    <?php if (!empty($is_admin_viewer)): ?>
                                        <div id="adminReplyBox_<?= $bl['id_binhluan'] ?>" class="mt-3 p-3 rounded-3 border border-warning d-none" style="margin-left: 58px; background: #fffef8;">
                                            <form action="index.php?action=sanphamchitiet&id=<?= $sp['id_sanpham'] ?>&act=admin_phan_hoi" method="POST">
                                                <input type="hidden" name="id_binhluan" value="<?= $bl['id_binhluan'] ?>">
                                                <label class="small fw-bold text-dark mb-1">
                                                    <i class="fas fa-user-shield text-warning me-1"></i> Nội dung phản hồi chính thức của Quản Trị Viên (Để trống nếu muốn xóa phản hồi):
                                                </label>
                                                <textarea name="phan_hoi_admin" rows="2" class="form-control form-control-sm mb-2" placeholder="Nhập câu trả lời của cửa hàng dành cho khách hàng..."><?= htmlspecialchars($bl['phan_hoi_admin'] ?? '') ?></textarea>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAdminReplyBox(<?= $bl['id_binhluan'] ?>)">Đóng</button>
                                                    <button type="submit" class="btn btn-sm btn-warning fw-bold">Lưu Phản Hồi QTV</button>
                                                </div>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ================= SẢN PHẨM CÙNG BỘ SƯU TẬP ================= -->
        <?php if (!empty($sp_cungloai)): ?>
            <div class="my-5 pt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="font-serif text-dark m-0"><i class="fas fa-couch text-warning me-2"></i> Tác Phẩm Cùng Bộ Sưu Tập</h3>
                    <a href="index.php?action=sanpham&id_loai=<?= $sp['id_loai'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row g-4">
                    <?php foreach ($sp_cungloai as $item): ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="product-card">
                                <div class="product-img-box">
                                    <img src="Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" alt="<?= htmlspecialchars($item['ten_sanpham']) ?>">
                                    <span class="product-badge-direct">MUA NGAY</span>
                                </div>
                                <div class="product-body">
                                    <div class="product-material-tag">
                                        <i class="fas fa-tree text-warning me-1"></i> <?= htmlspecialchars($item['chat_lieu']) ?>
                                    </div>
                                    <h4 class="product-title">
                                        <a href="index.php?action=sanphamchitiet&id=<?= $item['id_sanpham'] ?>">
                                            <?= htmlspecialchars($item['ten_sanpham']) ?>
                                        </a>
                                    </h4>
                                    <div class="product-price-box">
                                        <div>
                                            <span class="d-block text-muted small">Giá bán:</span>
                                            <span class="product-price"><?= number_format($item['gia_ban'], 0, ',', '.') ?> đ</span>
                                        </div>
                                        <button type="button" class="btn-add-cart-mini" onclick="quickAddToCart(<?= $item['id_sanpham'] ?>)" title="Thêm vào giỏ hàng">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= LIGHTBOX MODAL (PHÓNG TO ẢNH FULL-SIZE) ================= -->
<div class="antique-lightbox-backdrop" id="antiqueLightbox" onclick="closeLightbox(event)">
    <button type="button" class="lightbox-close-btn" onclick="closeLightbox()" title="Đóng">&times;</button>
    <button type="button" class="lightbox-nav-btn lightbox-prev" onclick="navigateLightbox(-1)" title="Ảnh trước">
        <i class="fas fa-chevron-left"></i>
    </button>
    <div class="lightbox-content-box" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt="Ảnh phóng to chi tiết gỗ">
    </div>
    <button type="button" class="lightbox-nav-btn lightbox-next" onclick="navigateLightbox(1)" title="Ảnh sau">
        <i class="fas fa-chevron-right"></i>
    </button>
    <div class="lightbox-caption-tag" id="lightboxCaption"></div>
</div>

<!-- ================= VIDEO POPUP MODAL ================= -->
<div class="modal fade" id="antiqueVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden" style="background: #111;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title text-white font-serif"><i class="fab fa-youtube text-danger me-2"></i> <?= htmlspecialchars($sp['ten_sanpham']) ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow">
                    <iframe src="<?= htmlspecialchars($video_embed_url) ?>" title="Video giới thiệu sản phẩm" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="mt-3 text-white-50 small">
                    <i class="fas fa-video me-1"></i> Video quay cận cảnh chất gỗ gụ mật, mộng thắt thủ công và đường nét đục tích cổ đồ tại xưởng mộc.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT ĐIỀU KHIỂN GALLERY, LIGHTBOX VÀ SỐ LƯỢNG -->
<script>
    // Dữ liệu danh sách ảnh Gallery
    const galleryItems = <?= json_encode($gallery_items, JSON_UNESCAPED_UNICODE) ?>;
    let currentActiveIndex = 0;

    // Chuyển ảnh chính khi bấm Thumbnail
    function switchGalleryPhoto(index, fullSrc, title) {
        currentActiveIndex = index;
        const mainImg = document.getElementById('mainProductView');
        if (mainImg) {
            mainImg.style.opacity = '0.3';
            setTimeout(() => {
                mainImg.src = fullSrc;
                mainImg.alt = title;
                mainImg.style.opacity = '1';
            }, 150);
        }

        // Đổi trạng thái active viền vàng trên thumbnails
        const thumbCells = document.querySelectorAll('.thumb-cell');
        thumbCells.forEach(cell => cell.classList.remove('active-thumb'));
        if (thumbCells[index]) {
            thumbCells[index].classList.add('active-thumb');
        }
    }

    // Mở Lightbox xem ảnh kích thước đầy đủ
    function openLightbox(index) {
        if (!galleryItems || galleryItems.length === 0) return;
        currentActiveIndex = index;
        const lightbox = document.getElementById('antiqueLightbox');
        const lbImg = document.getElementById('lightboxImg');
        const lbCap = document.getElementById('lightboxCaption');
        
        lbImg.src = galleryItems[currentActiveIndex].full;
        lbCap.innerHTML = `${galleryItems[currentActiveIndex].title} <span class="text-warning ms-2">(${currentActiveIndex + 1}/${galleryItems.length})</span>`;
        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Đóng Lightbox
    function closeLightbox(e) {
        if (!e || e.target.id === 'antiqueLightbox' || e.target.classList.contains('lightbox-close-btn')) {
            const lightbox = document.getElementById('antiqueLightbox');
            lightbox.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    }

    // Điều hướng ảnh trước / sau trong Lightbox
    function navigateLightbox(direction) {
        currentActiveIndex += direction;
        if (currentActiveIndex < 0) currentActiveIndex = galleryItems.length - 1;
        if (currentActiveIndex >= galleryItems.length) currentActiveIndex = 0;

        const lbImg = document.getElementById('lightboxImg');
        const lbCap = document.getElementById('lightboxCaption');
        lbImg.src = galleryItems[currentActiveIndex].full;
        lbCap.innerHTML = `${galleryItems[currentActiveIndex].title} <span class="text-warning ms-2">(${currentActiveIndex + 1}/${galleryItems.length})</span>`;
    }

    // Bắt phím ESC và mũi tên điều hướng bàn phím
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('antiqueLightbox');
        if (lightbox && lightbox.classList.contains('show')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') navigateLightbox(-1);
            if (e.key === 'ArrowRight') navigateLightbox(1);
        }
    });

    // Mở Modal Video
    function openVideoModal() {
        const modal = new bootstrap.Modal(document.getElementById('antiqueVideoModal'));
        modal.show();
    }

    // Tăng giảm số lượng sản phẩm
    function changeQty(step) {
        const input = document.getElementById('productQtyInput');
        if (!input) return;
        let val = parseInt(input.value) || 1;
        val += step;
        if (val < 1) val = 1;
        const max = parseInt(input.getAttribute('max')) || 99;
        if (val > max) val = max;
        input.value = val;
    }

    // Chọn số sao đánh giá sản phẩm (1 -> 5 sao)
    function selectRatingStar(star) {
        const input = document.getElementById('ratingStarInput');
        const label = document.getElementById('ratingStarLabel');
        const icons = document.querySelectorAll('.star-pick-icon');
        if (input) input.value = star;

        const labels = {
            1: '1 Sao - Không hài lòng',
            2: '2 Sao - Tạm được',
            3: '3 Sao - Bình thường',
            4: '4 Sao - Hài lòng / Đẹp',
            5: '5 Sao - Tuyệt vời / Đáng sưu tầm'
        };
        if (label && labels[star]) {
            label.textContent = labels[star];
        }

        icons.forEach(icon => {
            const val = parseInt(icon.getAttribute('data-val')) || 5;
            if (val <= star) {
                icon.classList.remove('far', 'text-secondary');
                icon.classList.add('fas', 'text-warning');
            } else {
                icon.classList.remove('fas', 'text-warning');
                icon.classList.add('far', 'text-secondary');
            }
        });
    }

    // Thêm nhanh gợi ý nhận xét vào ô bình luận
    function appendQuickReviewTag(tagText) {
        const ta = document.getElementById('reviewContentTextarea');
        if (!ta) return;
        const current = ta.value.trim();
        ta.value = current ? (current + '. ' + tagText) : tagText;
        ta.focus();
    }

    // Bật/tắt khung sửa bình luận của khách hàng
    function toggleEditCommentBox(id) {
        const box = document.getElementById('editCommentBox_' + id);
        if (box) box.classList.toggle('d-none');
    }

    // Bật/tắt khung phản hồi của Quản trị viên ngay trên trang sản phẩm
    function toggleAdminReplyBox(id) {
        const box = document.getElementById('adminReplyBox_' + id);
        if (box) box.classList.toggle('d-none');
    }
</script>
