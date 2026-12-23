    </main>

    <?php
    if (!isset($shop_info)) {
        $thongtinModel = new thongtin();
        $shop_info = $thongtinModel->getThongTinChinh();
    }
    ?>
    <!-- FOOTER -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row g-4">
                <!-- Cột 1: Thông tin Showroom -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="Content/imagetourdien/logo.png" alt="Logo" style="width: 40px; height: 40px; object-fit: contain; border-radius: 50%; box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                        <h4 class="m-0 text-white font-serif"><?= htmlspecialchars($shop_info['ten_tiem']) ?></h4>
                    </div>
                    <p class="text-secondary small mb-3">
                        <?= htmlspecialchars($shop_info['gioi_thieu']) ?>
                    </p>
                    <p class="small mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Trụ sở chính: <?= htmlspecialchars($shop_info['dia_chi']) ?></p>
                    <p class="small mb-1"><i class="bi bi-telephone-fill text-warning me-2"></i> Hotline: <strong><?= htmlspecialchars($shop_info['hotline']) ?></strong></p>
                    <p class="small mb-0"><i class="bi bi-envelope-fill text-warning me-2"></i> Email: <?= htmlspecialchars($shop_info['email']) ?></p>
                </div>

                <!-- Cột 2: Danh mục nội thất chính -->
                <div class="col-lg-2 col-md-6">
                    <h5>Danh Mục Đồ Gỗ</h5>
                    <ul class="footer-links">
                        <li><a href="index.php?action=sanpham&id_loai=1"><i class="fas fa-chevron-right text-warning me-1"></i> Bàn ghế phòng khách</a></li>
                        <li><a href="index.php?action=sanpham&id_loai=2"><i class="fas fa-chevron-right text-warning me-1"></i> Tủ kệ chạm khảm</a></li>
                        <li><a href="index.php?action=sanpham&id_loai=3"><i class="fas fa-chevron-right text-warning me-1"></i> Bàn ăn gỗ nguyên tấm</a></li>
                        <li><a href="index.php?action=sanpham&id_loai=4"><i class="fas fa-chevron-right text-warning me-1"></i> Giường & Sập gụ xưa</a></li>
                        <li><a href="index.php?action=sanpham&id_loai=5"><i class="fas fa-chevron-right text-warning me-1"></i> Đồng hồ ODO & Đèn cổ</a></li>
                        <li><a href="index.php?action=sanpham&id_loai=6"><i class="fas fa-chevron-right text-warning me-1"></i> Tượng gỗ phong thủy</a></li>
                    </ul>
                </div>

                <!-- Cột 3: Chính sách & Dịch vụ -->
                <div class="col-lg-3 col-md-6">
                    <h5>Cam Kết & Dịch Vụ</h5>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-shield-alt text-warning me-1"></i> Cam kết 100% gỗ chuẩn tuổi</a></li>
                        <li><a href="#"><i class="fas fa-truck-moving text-warning me-1"></i> Vận chuyển xe tải chuyên dụng</a></li>
                        <li><a href="#"><i class="fas fa-balance-scale text-warning me-1"></i> Quy chế sàn đấu giá minh bạch</a></li>
                        <li><a href="#"><i class="fas fa-certificate text-warning me-1"></i> Giấy thẩm định niên đại nghệ nhân</a></li>
                        <li><a href="#"><i class="fas fa-hand-holding-usd text-warning me-1"></i> Thu mua & Nhận ký gửi đồ cổ</a></li>
                    </ul>
                </div>

                <!-- Cột 4: Đăng ký nhận tin & Đấu giá -->
                <div class="col-lg-3 col-md-6">
                    <h5>Nhận Bản Tin Đấu Giá</h5>
                    <p class="small text-secondary mb-3">Đăng ký để nhận thông báo sớm nhất về các phiên đấu giá cổ vật quý hiếm sắp mở sàn.</p>
                    <form onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã đăng ký nhận bản tin đấu giá!');">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control form-control-sm" placeholder="Nhập email của bạn..." required>
                            <button class="btn btn-warning btn-sm fw-bold" type="submit">Gửi</button>
                        </div>
                    </form>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="btn btn-sm btn-outline-warning rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-warning rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-warning rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom text-center">
                <p class="mb-0">© <?= date('Y') ?> <?= htmlspecialchars($shop_info['ten_tiem']) ?>. Toàn bộ bản quyền được bảo lưu. Đồ gỗ mỹ nghệ & Đấu giá cổ vật cao cấp.</p>
            </div>
        </div>
    </footer>

    <!-- Global Auction Notification Toast Container -->
    <div class="toast-container position-fixed bottom-0 start-0 p-3" id="globalAuctionToastContainer" style="z-index: 9998;"></div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom Auction JS -->
    <script src="Content/js/auction.js"></script>
    <script src="Content/js/main.js"></script>
    <?php if (isset($_SESSION['user_id'])): ?>
    <script>
    // Global Auction Notification Polling (Thông báo thắng cuộc / chuyển quyền Hạng 2, Hạng 3 / bị vượt giá)
    (function() {
        function checkGlobalAuctionEvents() {
            fetch('index.php?action=daugia&act=api_notifications')
                .then(r => r.json())
                .then(data => {
                    if (!data || !data.status || !Array.isArray(data.events)) return;
                    const container = document.getElementById('globalAuctionToastContainer');
                    if (!container) return;

                    data.events.forEach(ev => {
                        const storageKey = 'notified_auc_' + ev.key;
                        if (sessionStorage.getItem(storageKey)) return;
                        sessionStorage.setItem(storageKey, '1');

                        const toastId = 'toast_' + Math.random().toString(36).substring(2, 9);
                        const bgClass = (ev.type === 'win' || ev.type === 'pass') ? 'bg-dark border-warning' : 'bg-dark border-danger';
                        const html = `
                            <div id="${toastId}" class="toast text-white ${bgClass} border-2 shadow-lg rounded-4 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header bg-dark text-warning border-secondary rounded-top-4">
                                    <i class="fas fa-gavel me-2"></i>
                                    <strong class="me-auto">${ev.title}</strong>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                                </div>
                                <div class="toast-body">
                                    <p class="small mb-2">${ev.message}</p>
                                    <a href="${ev.url}" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3">
                                        Xem & Xử lý ngay <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        `;
                        container.insertAdjacentHTML('beforeend', html);
                        const el = document.getElementById(toastId);
                        if (el && typeof bootstrap !== 'undefined') {
                            new bootstrap.Toast(el, { delay: 9000 }).show();
                        }
                    });
                })
                .catch(() => {});
        }
        setTimeout(checkGlobalAuctionEvents, 2000);
        setInterval(checkGlobalAuctionEvents, 12000);
    })();
    </script>
    <?php endif; ?>
</body>
</html>
