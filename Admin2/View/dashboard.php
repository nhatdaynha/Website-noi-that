<!-- ADMIN DASHBOARD (dashboard.php) -->
<div class="row g-4 mb-4">
    <!-- KPI CARD 1: TỔNG DOANH THU -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="kpi-icon primary">
                <i class="bi bi-coin"></i>
            </div>
            <div class="kpi-info">
                <h5>Tổng Doanh Thu</h5>
                <h2><?= number_format($kpi['tong_doanh_thu'] ?? 0, 0, ',', '.') ?> đ</h2>
            </div>
        </div>
    </div>

    <!-- KPI CARD 2: TỔNG ĐƠN HÀNG -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="kpi-icon gold">
                <i class="bi bi-bag-check"></i>
            </div>
            <div class="kpi-info">
                <h5>Đơn Hàng / Chờ Duyệt</h5>
                <h2><?= $kpi['tong_don_hang'] ?? 0 ?> <small class="text-danger fs-6 fw-bold">(<?= $kpi['don_cho_duyet'] ?? 0 ?> chờ)</small></h2>
            </div>
        </div>
    </div>

    <!-- KPI CARD 3: PHIÊN ĐẤU GIÁ -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="kpi-icon danger">
                <i class="fa-solid fa-gavel text-danger"></i>
            </div>
            <div class="kpi-info">
                <h5>Đang Mở / Đã Chốt</h5>
                <h2><?= $kpi['phien_dang_chay'] ?? 0 ?> <small class="text-success fs-6 fw-bold">(<?= $kpi['phien_thanh_cong'] ?? 0 ?> thắng)</small></h2>
            </div>
        </div>
    </div>

    <!-- KPI CARD 4: KHÁCH HÀNG -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div class="kpi-icon info">
                <i class="bi bi-people"></i>
            </div>
            <div class="kpi-info">
                <h5>Tổng Khách Hàng</h5>
                <h2><?= $kpi['tong_khach_hang'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- BIỂU ĐỒ DOANH THU & DANH MỤC (CHART.JS) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-graph-up text-warning me-2"></i> Xu Hướng Doanh Thu Theo Tháng (VNĐ)</h5>
            </div>
            <div class="admin-card-body">
                <canvas id="revenueChart" height="130"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-pie-chart text-warning me-2"></i> Doanh Thu Theo Danh Mục</h5>
            </div>
            <div class="admin-card-body">
                <canvas id="categoryChart" height="230"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- BẢNG ĐƠN HÀNG MỚI NHẤT & PHIÊN ĐẤU GIÁ -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-receipt text-warning me-2"></i> Đơn Hàng Mới Cần Xử Lý</h5>
                <a href="index.php?action=hoadon" class="btn btn-sm btn-outline-dark rounded-pill">Xem tất cả</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_orders)): ?>
                                <?php foreach ($recent_orders as $ord): ?>
                                    <tr>
                                        <td class="fw-bold text-danger">#HD-<?= str_pad($ord['id_hoadon'], 5, '0', STR_PAD_LEFT) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($ord['ten_nguoi_nhan']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($ord['dien_thoai_nhan']) ?></small>
                                        </td>
                                        <td class="fw-bold"><?= number_format($ord['tong_tien'], 0, ',', '.') ?> đ</td>
                                        <td>
                                            <?php
                                                $stt = $ord['trang_thai'];
                                                if ($stt == 0) echo '<span class="badge-status badge-pending">Chờ xác nhận</span>';
                                                elseif ($stt == 1) echo '<span class="badge-status badge-confirmed">Đã xác nhận</span>';
                                                elseif ($stt == 2) echo '<span class="badge-status badge-shipping">Đang giao</span>';
                                                elseif ($stt == 3) echo '<span class="badge-status badge-completed">Hoàn thành</span>';
                                                elseif ($stt == 4) echo '<span class="badge-status badge-canceled">Đã hủy</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <a href="index.php?action=chitiethoadon&id=<?= $ord['id_hoadon'] ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-3 text-muted">Chưa có đơn hàng nào</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-gavel text-warning me-2"></i> Phiên Đang Mở Sàn Live</h5>
                <a href="index.php?action=daugia" class="btn btn-sm btn-outline-dark rounded-pill">Quản lý sàn</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Hiện vật</th>
                                <th>Giá hiện tại</th>
                                <th>Lượt đấu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($active_auctions)): ?>
                                <?php foreach ($active_auctions as $auc): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="Content/imagetourdien/<?= htmlspecialchars($auc['hinh_anh']) ?>" class="table-thumb" alt="">
                                                <div>
                                                    <a href="index.php?action=daugia_detail&id=<?= $auc['id_daugia'] ?>" class="fw-bold text-dark text-decoration-none small">
                                                        <?= htmlspecialchars($auc['ten_sanpham']) ?>
                                                    </a>
                                                    <span class="badge-status badge-auction-live d-block mt-1" style="width: fit-content;">Đang mở</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-danger"><?= number_format($auc['gia_hien_tai'], 0, ',', '.') ?> đ</td>
                                        <td class="text-center fw-bold"><?= $auc['so_luot_dau'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-3 text-muted">Không có phiên đang mở</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT VẼ CHART.JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Biểu đồ Doanh thu theo tháng
    const ctxRev = document.getElementById('revenueChart');
    if (ctxRev) {
        new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: <?= json_encode($chart_labels) ?>,
                datasets: [{
                    label: 'Doanh Thu (VNĐ)',
                    data: <?= json_encode($chart_data) ?>,
                    borderColor: '#5c3016',
                    backgroundColor: 'rgba(212, 175, 55, 0.25)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#d4af37',
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return (value / 1000000).toLocaleString() + ' Tr';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Biểu đồ cơ cấu danh mục
    const ctxCat = document.getElementById('categoryChart');
    if (ctxCat) {
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($cat_labels) ?>,
                datasets: [{
                    data: <?= json_encode($cat_data) ?>,
                    backgroundColor: [
                        '#5c3016', '#d4af37', '#d97724', '#2e7d32', '#0288d1', '#7b1fa2'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    }
});
</script>
