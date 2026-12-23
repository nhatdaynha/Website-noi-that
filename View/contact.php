<!-- TRANG LIÊN HỆ & THẨM ĐỊNH ĐỒ GỖ (contact.php) -->
<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Liên hệ</li>
            </ol>
        </nav>
        <h1 class="font-serif text-white m-0"><i class="bi bi-envelope text-warning me-2"></i> Liên Hệ & Ký Gửi Đồ Gỗ Cổ</h1>
        <p class="text-light opacity-75 small m-0 mt-1">Showroom TP. Hồ Chí Minh - Thẩm định & Định giá hiện vật đồ gỗ quý</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                <h4 class="font-serif text-dark mb-3"><i class="bi bi-bank text-warning me-2"></i> Showroom Trưng Bày</h4>
                <p class="text-muted small mb-4"><?= htmlspecialchars($shop_info['gioi_thieu']) ?></p>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <strong class="d-block text-dark"><?= htmlspecialchars($shop_info['ten_tiem']) ?>:</strong>
                        <span class="text-muted small"><?= htmlspecialchars($shop_info['dia_chi']) ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div>
                        <strong class="d-block text-dark">Hotline & Zalo thẩm định:</strong>
                        <span class="text-danger fw-bold fs-6"><?= htmlspecialchars($shop_info['hotline']) ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <div>
                        <strong class="d-block text-dark">Thời gian mở cửa:</strong>
                        <span class="text-muted small"><?= htmlspecialchars($shop_info['gio_mo_cua']) ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <strong class="d-block text-dark">Email hỗ trợ:</strong>
                        <span class="text-muted small"><?= htmlspecialchars($shop_info['email']) ?></span>
                    </div>
                </div>

                <?php if (!empty($all_branches) && count($all_branches) > 1): ?>
                    <hr class="my-3 text-secondary">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-buildings text-warning me-1"></i> Các chi nhánh khác:</h6>
                    <?php foreach ($all_branches as $branch): ?>
                        <?php if ($branch['id_thongtin'] != $shop_info['id_thongtin']): ?>
                            <div class="border rounded-3 p-2 mb-2 bg-light">
                                <div class="fw-bold text-dark small"><?= htmlspecialchars($branch['ten_tiem']) ?></div>
                                <div class="small text-muted"><i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($branch['dia_chi']) ?></div>
                                <div class="small text-muted"><i class="bi bi-telephone me-1 text-success"></i><?= htmlspecialchars($branch['hotline']) ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                <h4 class="font-serif text-dark mb-2"><i class="bi bi-send-fill text-warning me-2"></i> Gửi Yêu Cầu Ký Gửi / Đấu Giá</h4>
                <p class="text-muted small mb-4">Quý khách sở hữu đồ nội thất gỗ cổ muốn định giá hoặc đưa lên sàn đấu giá, vui lòng để lại thông tin bên dưới.</p>

                <form onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã gửi yêu cầu! Chuyên gia thẩm định sẽ liên hệ lại trong vòng 24h.'); this.reset();">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Họ và tên <span class="text-danger">*</span>:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" placeholder="Nhập họ và tên của bạn" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Số điện thoại / Zalo <span class="text-danger">*</span>:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                                <input type="tel" class="form-control border-start-0" placeholder="Nhập số điện thoại / Zalo" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Loại đồ gỗ cần thẩm định:</label>
                        <select class="form-select">
                            <option>Bộ bàn ghế trường kỷ</option>
                            <option>Sập gụ, tủ chè khảm ốc</option>
                            <option>Đồng hồ ODO, đồng hồ cây cổ</option>
                            <option>Tượng gỗ nghệ thuật, tranh tứ quý</option>
                            <option>Đồ gỗ nội thất xưa khác</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">Mô tả tình trạng & niên đại món đồ:</label>
                        <textarea rows="4" class="form-control" placeholder="Mô tả chi tiết tình trạng món đồ, chất liệu gỗ, niên đại..."></textarea>
                    </div>

                    <button type="submit" class="btn w-100 fw-bold py-3 rounded-pill text-dark" style="background: linear-gradient(135deg, var(--gold-accent) 0%, var(--gold-dark) 100%); box-shadow: var(--shadow-gold);">
                        <i class="bi bi-send-check me-1"></i> GỬI YÊU CẦU THẨM ĐỊNH
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- BẢN ĐỒ ĐỊNH VỊ SHOWROOM TRƯNG BÀY (TƯƠNG TÁC LEAFLET) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <div class="card border-0 shadow-sm rounded-4 p-4 mt-5" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h4 class="font-serif text-dark m-0"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Bản Đồ Đường Đi Đến Showroom & Kho Tổng</h4>
                <small class="text-muted"><?= htmlspecialchars($shop_info['dia_chi']) ?></small>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=553/16/4+Luy+Ban+Bich,+Phu+Thanh,+Tan+Phu,+Ho+Chi+Minh" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-compass me-1"></i> Mở trên Google Maps
            </a>
        </div>
        <div id="contactShowroomMap" style="height: 360px; width: 100%; border-radius: 14px; border: 1.5px solid #e5d5c5; z-index: 1;"></div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mapContainer = document.getElementById('contactShowroomMap');
        if (!mapContainer || typeof L === 'undefined') return;
        const showroomLat = 10.7798;
        const showroomLng = 106.6335;
        const map = L.map('contactShowroomMap').setView([showroomLat, showroomLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        const marker = L.marker([showroomLat, showroomLng]).addTo(map);
        marker.bindPopup(`
            <div style="min-width:210px;">
                <strong style="color:#542b14;"><?= htmlspecialchars($shop_info['ten_tiem']) ?></strong><br>
                <small><?= htmlspecialchars($shop_info['dia_chi']) ?></small><br>
                <span style="color:#c0392b;font-weight:bold;">Hotline: <?= htmlspecialchars($shop_info['hotline']) ?></span>
            </div>
        `).openPopup();
    });
    </script>
</div>
