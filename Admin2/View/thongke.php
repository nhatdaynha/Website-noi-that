<!-- BÁO CÁO THỐNG KÊ DOANH THU & SẢN PHẨM (thongke.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Báo Cáo & Thống Kê Hoạt Động Kinh Doanh</h4>
        <span class="text-muted small">Phân tích chuyên sâu doanh thu bán hàng, đấu giá và nhóm hàng bán chạy</span>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- TOP SẢN PHẨM BÁN CHẠY -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-crown text-warning me-2"></i> Top Hiện Vật Bán Chạy Nhất</h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng bán</th>
                                <th>Tổng doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($top_sanpham)): ?>
                                <?php foreach ($top_sanpham as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="../Content/imagetourdien/<?= htmlspecialchars($item['hinh_anh']) ?>" class="table-thumb" alt="">
                                                <strong class="text-dark"><?= htmlspecialchars($item['ten_sanpham']) ?></strong>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold fs-6 text-primary"><?= $item['da_ban'] ?></td>
                                        <td class="fw-bold text-danger"><?= number_format($item['tong_doanh_thu'], 0, ',', '.') ?> đ</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">Chưa có dữ liệu</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- CƠ CẤU DOANH THU THEO DANH MỤC -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-chart-pie text-warning me-2"></i> Phân Tích Doanh Thu Theo Danh Mục Gỗ</h5>
            </div>
            <div class="admin-card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Danh mục đồ gỗ</th>
                                <th>Doanh số đóng góp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($doanhthu_loai)): ?>
                                <?php foreach ($doanhthu_loai as $cat): ?>
                                    <tr>
                                        <td><strong class="text-dark"><?= htmlspecialchars($cat['ten_loai']) ?></strong></td>
                                        <td class="fw-bold text-danger"><?= number_format($cat['tong_tien'], 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="text-center py-4 text-muted">Chưa có dữ liệu</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
