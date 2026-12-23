<!-- SÀN ĐẤU GIÁ TRỰC TUYẾN (daugia.php) -->
<div class="py-4" style="background: linear-gradient(135deg, #2b170c 0%, #46220f 100%); color: #ffffff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="index.php" class="text-warning">Trang chủ</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Sàn Đấu Giá Trực Tuyến</li>
                    </ol>
                </nav>
                <h1 class="font-serif text-white m-0"><i class="fa-solid fa-gavel text-warning me-2"></i> Sàn Đấu Giá Đồ Gỗ & Cổ Vật Xưa</h1>
                <p class="text-light opacity-75 small m-0 mt-1">Đấu giá minh bạch theo thời gian thực - Cam kết bảo mật danh tính & pháp lý chuẩn chỉ</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="index.php?action=profile&tab=auctions" class="btn btn-outline-warning btn-sm rounded-pill px-3">
                    <i class="bi bi-clock-history me-1"></i> Xem các phiên tôi đã tham gia
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- BỘ LỌC TRẠNG THÁI & DANH MỤC -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4" style="background: #ffffff;">
        <div class="row g-3 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2">
                    <a href="index.php?action=daugia&status=all<?= ($id_loai > 0) ? '&id_loai='.$id_loai : '' ?>" 
                       class="btn btn-sm <?= ($status === 'all') ? 'btn-dark' : 'btn-outline-secondary' ?> rounded-pill px-3">
                        Tất cả phiên
                    </a>
                    <a href="index.php?action=daugia&status=active<?= ($id_loai > 0) ? '&id_loai='.$id_loai : '' ?>" 
                       class="btn btn-sm <?= ($status === 'active') ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-3">
                        <i class="bi bi-fire me-1"></i> Đang mở sàn
                    </a>
                    <a href="index.php?action=daugia&status=upcoming<?= ($id_loai > 0) ? '&id_loai='.$id_loai : '' ?>" 
                       class="btn btn-sm <?= ($status === 'upcoming') ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' ?> rounded-pill px-3">
                        <i class="bi bi-hourglass-split me-1"></i> Sắp diễn ra
                    </a>
                    <a href="index.php?action=daugia&status=ended<?= ($id_loai > 0) ? '&id_loai='.$id_loai : '' ?>" 
                       class="btn btn-sm <?= ($status === 'ended') ? 'btn-secondary' : 'btn-outline-secondary' ?> rounded-pill px-3">
                        <i class="bi bi-check-circle me-1"></i> Đã kết thúc
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <form action="index.php" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="action" value="daugia">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                    <select name="id_loai" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="0">-- Tất cả danh mục đồ gỗ --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id_loai'] ?>" <?= ($id_loai == $cat['id_loai']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['ten_loai']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- DANH SÁCH CÁC PHIÊN ĐẤU GIÁ -->
    <div class="row g-4">
        <?php if (!empty($danhsach_daugia)): ?>
            <?php foreach ($danhsach_daugia as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="auction-card">
                        <div class="auction-img-box">
                            <img src="Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" alt="<?= htmlspecialchars($item['ten_sanpham']) ?>">
                            
                            <?php if ($item['trang_thai'] == 1): ?>
                                <span class="auction-badge-status">
                                    <i class="bi bi-circle-fill text-white" style="font-size: 0.55rem;"></i> ĐANG MỞ SÀN
                                </span>
                                <div class="auction-countdown-overlay">
                                    <div class="timer-box">
                                        <i class="bi bi-clock text-warning me-1"></i>
                                        <span class="auction-timer" data-seconds="<?= $item['giay_con_lai'] ?>">
                                            Đang tải...
                                        </span>
                                    </div>
                                </div>
                            <?php elseif ($item['trang_thai'] == 0): ?>
                                <span class="auction-badge-status upcoming">
                                    <i class="bi bi-clock"></i> SẮP DIỄN RA
                                </span>
                            <?php elseif ($item['trang_thai'] == 2): ?>
                                <span class="auction-badge-status won">
                                    <i class="bi bi-trophy"></i> ĐÃ ĐẤU THÀNH CÔNG
                                </span>
                            <?php else: ?>
                                <span class="auction-badge-status ended">
                                    <i class="bi bi-x-circle"></i> ĐÃ KẾT THÚC
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="auction-body">
                            <div class="auction-category"><?= htmlspecialchars($item['ten_loai']) ?></div>
                            <h3 class="auction-title">
                                <a href="index.php?action=daugiachitiet&id=<?= $item['id_daugia'] ?>">
                                    <?= htmlspecialchars($item['ten_sanpham']) ?>
                                </a>
                            </h3>
                            <div class="auction-meta">
                                <span><i class="bi bi-tree text-warning me-1"></i> <?= htmlspecialchars($item['chat_lieu']) ?></span>
                                <span><i class="bi bi-geo-alt text-warning me-1"></i> <?= htmlspecialchars($item['xuat_xu']) ?></span>
                            </div>

                            <div class="auction-price-row">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="price-label">
                                        <?= ($item['trang_thai'] == 2) ? 'Giá chốt thắng:' : 'Giá cao nhất hiện tại:' ?>
                                    </span>
                                    <span class="bid-count-tag"><i class="fa-solid fa-gavel me-1"></i> <?= $item['so_luot_dau'] ?> lượt đấu</span>
                                </div>
                                <div class="price-current">
                                    <?= number_format($item['gia_hien_tai'], 0, ',', '.') ?> <small style="font-size: 0.8rem;">VNĐ</small>
                                </div>
                                <div class="d-flex justify-content-between text-muted small mt-1">
                                    <span>Khởi điểm: <?= number_format($item['gia_khoi_diem'], 0, ',', '.') ?> đ</span>
                                    <span>Bước: +<?= number_format($item['buoc_gia'], 0, ',', '.') ?> đ</span>
                                </div>
                            </div>

                            <a href="index.php?action=daugiachitiet&id=<?= $item['id_daugia'] ?>" class="btn-bid-action">
                                <?php if ($item['trang_thai'] == 1): ?>
                                    <i class="fa-solid fa-gavel me-1"></i> Vào Phòng Đặt Giá Ngay
                                <?php else: ?>
                                    <i class="bi bi-eye me-1"></i> Xem Kết Quả Phiên
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded-4 shadow-sm">
                    <i class="fa-solid fa-gavel fa-3x text-muted mb-3"></i>
                    <h4>Không tìm thấy phiên đấu giá phù hợp</h4>
                    <p class="text-muted">Vui lòng thử chọn danh mục hoặc trạng thái khác!</p>
                    <a href="index.php?action=daugia" class="btn btn-warning rounded-pill px-4">Xem tất cả phiên</a>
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
                        <a class="page-link" href="index.php?action=daugia&page=<?= $i ?>&status=<?= $status ?>&id_loai=<?= $id_loai ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
