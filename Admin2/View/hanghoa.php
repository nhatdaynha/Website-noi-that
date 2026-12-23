<!-- QUẢN LÝ SẢN PHẨM (hanghoa.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Danh Sách Đồ Gỗ & Hiện Vật Nội Thất</h4>
        <span class="text-muted small">Quản lý kho hiện vật, album nhiều ảnh, video và phân loại sản phẩm</span>
    </div>
    <a href="index.php?action=edithanghoa&act=add" class="btn btn-admin-gold">
        <i class="fas fa-plus-circle me-1"></i> Thêm Sản Phẩm Mới
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-auto-dismiss rounded-3 py-2 small mb-4"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 75px;">Ảnh</th>
                        <th>Tên sản phẩm & Album</th>
                        <th>Danh mục</th>
                        <th>Chất liệu gỗ</th>
                        <th>Tình trạng</th>
                        <th>Giá bán / Sàn</th>
                        <th>Hình thức</th>
                        <th>Kho</th>
                        <th style="width: 140px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danhsach_sp)): ?>
                        <?php foreach ($danhsach_sp as $sp): ?>
                            <tr>
                                <td>
                                    <div class="position-relative d-inline-block">
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($sp['hinh_anh']) ?>" class="table-thumb" alt="" onerror="this.src='../Content/imagetourdien/default_avatar.jpg'">
                                        <?php if (!empty($sp['video_url'])): ?>
                                            <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-danger shadow-sm" style="font-size: 0.6rem; transform: translate(25%, 25%);" title="Có video giới thiệu">
                                                <i class="fas fa-play"></i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($sp['ten_sanpham']) ?></strong>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                        <small class="text-muted text-truncate d-inline-block" style="max-width: 220px; vertical-align: middle;" title="<?= htmlspecialchars($sp['kich_thuoc'] ?? 'N/A') ?>">
    Kích thước: <?= htmlspecialchars(mb_strimwidth($sp['kich_thuoc'] ?? 'N/A', 0, 30, '...')) ?>
</small>
                                        <?php 
                                            $galCount = 0;
                                            if (!empty($sp['hinh_anh_phu'])) {
                                                $d = json_decode($sp['hinh_anh_phu'], true);
                                                if (is_array($d)) $galCount = count($d);
                                            }
                                        ?>
                                        <?php if ($galCount > 0): ?>
                                            <span class="badge bg-warning-subtle text-dark border border-warning" style="font-size: 0.7rem;">
                                                <i class="fas fa-images text-warning me-1"></i> <?= $galCount ?> ảnh
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($sp['video_url'])): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger" style="font-size: 0.7rem;">
                                                <i class="fas fa-video me-1"></i> Video
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($sp['ten_loai']) ?></span></td>
                                <td><?= htmlspecialchars($sp['chat_lieu']) ?></td>
                                <td style="max-width: 160px;">
    <span class="badge bg-success small text-truncate d-inline-block" style="max-width: 150px; vertical-align: middle;" title="<?= htmlspecialchars($sp['tinh_trang']) ?>">
        <?= htmlspecialchars(mb_strimwidth($sp['tinh_trang'] ?? '', 0, 22, '...')) ?>
    </span>
</td>
                                <td>
                                    <?php if ($sp['loai_hinh'] == 1): ?>
                                        <span class="text-danger fw-bold">Sàn: <?= number_format($sp['gia_khoi_diem'], 0, ',', '.') ?> đ</span>
                                    <?php else: ?>
                                        <span class="text-primary fw-bold"><?= number_format($sp['gia_ban'], 0, ',', '.') ?> đ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        if ($sp['loai_hinh'] == 0) echo '<span class="badge bg-info">Bán ngay</span>';
                                        elseif ($sp['loai_hinh'] == 1) echo '<span class="badge bg-danger">Đấu giá</span>';
                                        elseif ($sp['loai_hinh'] == 2) echo '<span class="badge bg-warning text-dark">Cả hai</span>';
                                    ?>
                                </td>
                                <td class="fw-bold"><?= $sp['so_luong_ton'] ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="index.php?action=edithanghoa&act=edit&id=<?= $sp['id_sanpham'] ?>" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa" onclick="confirmDelete('index.php?action=hanghoa&act=delete&id=<?= $sp['id_sanpham'] ?>')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Chưa có sản phẩm nào trong hệ thống</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>