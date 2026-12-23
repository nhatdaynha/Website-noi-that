<!-- QUẢN LÝ DANH MỤC (loaisanpham.php) -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="font-serif text-dark m-0">Danh Mục Phân Loại Đồ Gỗ</h4>
        <span class="text-muted small">Quản lý các nhóm sản phẩm (Trường kỷ, Sập gụ, Tủ chè, Đồng hồ...)</span>
    </div>
    <a href="index.php?action=addloaisanpham" class="btn btn-admin-gold">
        <i class="fas fa-plus-circle me-1"></i> Thêm Danh Mục Mới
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
                        <th style="width: 80px;">Mã loại</th>
                        <th style="width: 70px;">Ảnh</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả danh mục</th>
                        <th>Số lượng sản phẩm</th>
                        <th style="width: 140px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danhsach_loai)): ?>
                        <?php foreach ($danhsach_loai as $loai): ?>
                            <tr>
                                <td class="fw-bold">#L-<?= $loai['id_loai'] ?></td>
                                <td>
                                    <?php if (!empty($loai['hinh_anh'])): ?>
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($loai['hinh_anh']) ?>" class="table-thumb" alt="">
                                    <?php else: ?>
                                        <div class="table-thumb bg-light d-flex align-items-center justify-content-center text-muted"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td><strong class="text-dark"><?= htmlspecialchars($loai['ten_loai']) ?></strong></td>
                                <td class="text-muted small"><?= htmlspecialchars($loai['mo_ta']) ?></td>
                                <td>
                                    <span class="badge bg-warning text-dark fw-bold"><?= $loai['so_luong_sp'] ?> sản phẩm</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="index.php?action=editloaisanpham&id=<?= $loai['id_loai'] ?>" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa" onclick="confirmDelete('index.php?action=loaisanpham&act=delete&id=<?= $loai['id_loai'] ?>')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Chưa có danh mục nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
