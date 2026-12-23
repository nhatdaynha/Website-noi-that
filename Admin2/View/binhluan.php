<?php
$baseFilterParams = ($filter_id_sp > 0 ? "&id_sanpham=$filter_id_sp" : "")
    . ($filter_sao > 0 ? "&so_sao=$filter_sao" : "")
    . ($filter_status !== 'all' ? "&status_filter=" . urlencode($filter_status) : "")
    . ($filter_kw !== '' ? "&keyword=" . urlencode($filter_kw) : "");
?>

<!-- THÔNG BÁO FLASH ADMIN -->
<?php if (!empty($_SESSION['admin_bl_msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['admin_bl_msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['admin_bl_msg']); ?>
<?php endif; ?>

<!-- 1. THẺ KPI TỔNG QUAN BÌNH LUẬN & ĐÁNH GIÁ -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3" style="background: linear-gradient(135deg, #2b1810, #4a2a1b); color: #fff;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase fw-semibold">Tổng Bình Luận Toàn Sàn</div>
                    <h2 class="fw-bold text-warning m-0 mt-1"><?= (int)$kpi_binhluan['tong_binh_luan'] ?></h2>
                    <div class="small text-white-50 mt-1">
                        Điểm TB: <strong class="text-warning"><?= number_format($kpi_binhluan['diem_trung_binh'], 1) ?> <i class="fas fa-star"></i></strong>
                    </div>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(212,175,55,0.2); color: #d4af37; font-size: 1.5rem;">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Đang Hiển Thị Công Khai</div>
                    <h2 class="fw-bold text-success m-0 mt-1"><?= (int)$kpi_binhluan['dang_hien_thi'] ?></h2>
                    <a href="index.php?action=binhluan&status_filter=visible" class="small text-decoration-none text-success">
                        Lọc bình luận hiển thị <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-success-subtle text-success" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-eye-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Chưa Phản Hồi QTV</div>
                    <h2 class="fw-bold text-primary m-0 mt-1"><?= (int)$kpi_binhluan['chua_phan_hoi'] ?></h2>
                    <a href="index.php?action=binhluan&status_filter=unreplied" class="small text-decoration-none text-primary">
                        Xem cần trả lời ngay <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-reply-all-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Đang Ẩn / Vi Phạm Spam</div>
                    <h2 class="fw-bold text-danger m-0 mt-1"><?= (int)($kpi_binhluan['dang_an'] + $kpi_binhluan['vi_pham']) ?></h2>
                    <div class="small text-muted mt-1">
                        Ẩn: <strong><?= (int)$kpi_binhluan['dang_an'] ?></strong> | Vi phạm: <strong><?= (int)$kpi_binhluan['vi_pham'] ?></strong>
                    </div>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger-subtle text-danger" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. THANH ĐIỀU HƯỚNG TAB -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <ul class="nav nav-pills gap-2">
        <li class="nav-item">
            <a class="nav-link rounded-pill px-4 fw-bold <?= ($active_tab === 'all_comments') ? 'active bg-dark text-warning' : 'bg-white text-dark border' ?>"
               href="index.php?action=binhluan&tab=all_comments">
                <i class="bi bi-chat-left-quote me-1"></i> Kiểm Duyệt & Phản Hồi Bình Luận (<?= count($danhsach_binhluan) ?>)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill px-4 fw-bold <?= ($active_tab === 'by_product') ? 'active bg-dark text-warning' : 'bg-white text-dark border' ?>"
               href="index.php?action=binhluan&tab=by_product">
                <i class="bi bi-bar-chart-steps me-1"></i> Thống Kê Đánh Giá Theo Sản Phẩm (<?= count($thongke_theo_sp) ?>)
            </a>
        </li>
    </ul>

    <?php if ((int)$kpi_binhluan['vi_pham'] > 0): ?>
        <a href="index.php?action=binhluan&act=xoa_vi_pham"
           class="btn btn-danger btn-sm rounded-pill px-3 fw-bold"
           onclick="return confirm('Xóa vĩnh viễn toàn bộ <?= (int)$kpi_binhluan['vi_pham'] ?> bình luận đang bị đánh dấu Vi phạm / Spam?');">
            <i class="bi bi-trash3-fill me-1"></i> Dọn Sạch Bình Luận Vi Phạm (<?= (int)$kpi_binhluan['vi_pham'] ?>)
        </a>
    <?php endif; ?>
</div>

<?php if ($active_tab === 'by_product'): ?>
    <!-- ================= TAB 2: THỐNG KÊ ĐÁNH GIÁ THEO TỪNG SẢN PHẨM ================= -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold m-0 text-dark">
                <i class="bi bi-box-seam text-warning me-2"></i> Tổng Hợp Điểm Đánh Giá & Số Lượng Bình Luận Theo Từng Sản Phẩm
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">Mã SP</th>
                        <th>Sản Phẩm Nội Thất</th>
                        <th class="text-center">Tổng Bình Luận</th>
                        <th class="text-center">Điểm Trung Bình</th>
                        <th class="text-center">Đang Hiển Thị / Ẩn</th>
                        <th class="text-center">Chưa Phản Hồi</th>
                        <th class="text-end">Thao Tác Quản Trị</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($thongke_theo_sp)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Chưa có sản phẩm nào được bình luận.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($thongke_theo_sp as $spStat): ?>
                            <tr>
                                <td class="fw-bold">#<?= $spStat['id_sanpham'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($spStat['hinh_anh']) ?>"
                                             alt="" style="width: 54px; height: 54px; object-fit: cover; border-radius: 10px; border: 1px solid #ddd;">
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($spStat['ten_sanpham']) ?></div>
                                            <div class="small text-muted">Giá bán: <?= number_format($spStat['gia_ban'], 0, ',', '.') ?> đ</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark rounded-pill px-3 py-2 fs-6"><?= (int)$spStat['tong_bl'] ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="fw-bold text-warning fs-5">
                                        <?= number_format($spStat['tb_sao'], 1) ?> <i class="fas fa-star"></i>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle me-1">
                                        Hiện: <?= (int)$spStat['sl_hien_thi'] ?>
                                    </span>
                                    <?php if ((int)$spStat['sl_an'] > 0): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            Ẩn/Spam: <?= (int)$spStat['sl_an'] ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ((int)$spStat['sl_chua_tl'] > 0): ?>
                                        <span class="badge bg-warning text-dark">
                                            <?= (int)$spStat['sl_chua_tl'] ?> chưa trả lời
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-success border">
                                            <i class="bi bi-check2-all"></i> Đã phản hồi hết
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?action=binhluan&tab=all_comments&id_sanpham=<?= $spStat['id_sanpham'] ?>"
                                       class="btn btn-sm btn-dark rounded-pill px-3">
                                        <i class="bi bi-funnel me-1"></i> Xem các bình luận SP này
                                    </a>
                                    <a href="../index.php?action=sanphamchitiet&id=<?= $spStat['id_sanpham'] ?>#khuVucBinhLuan"
                                       target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-box-arrow-up-right"></i> Mở trang SP
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <!-- ================= TAB 1: BỘ LỌC & DANH SÁCH KIỂM DUYỆT BÌNH LUẬN ================= -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <form action="index.php" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="binhluan">
            <input type="hidden" name="tab" value="all_comments">

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Lọc theo Sản phẩm:</label>
                <select name="id_sanpham" class="form-select form-select-sm">
                    <option value="0">-- Tất cả sản phẩm --</option>
                    <?php foreach ($danhsach_sp_filter as $spf): ?>
                        <option value="<?= $spf['id_sanpham'] ?>" <?= ($filter_id_sp === (int)$spf['id_sanpham']) ? 'selected' : '' ?>>
                            #<?= $spf['id_sanpham'] ?> - <?= htmlspecialchars(mb_strimwidth($spf['ten_sanpham'], 0, 42, '...')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Mức đánh giá sao:</label>
                <select name="so_sao" class="form-select form-select-sm">
                    <option value="0">-- Tất cả số sao --</option>
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                        <option value="<?= $s ?>" <?= ($filter_sao === $s) ? 'selected' : '' ?>><?= $s ?> Sao (<?= str_repeat('★', $s) ?>)</option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Trạng thái kiểm duyệt:</label>
                <select name="status_filter" class="form-select form-select-sm">
                    <option value="all" <?= ($filter_status === 'all') ? 'selected' : '' ?>>-- Tất cả trạng thái --</option>
                    <option value="visible" <?= ($filter_status === 'visible') ? 'selected' : '' ?>>Đang hiển thị công khai</option>
                    <option value="hidden" <?= ($filter_status === 'hidden') ? 'selected' : '' ?>>Đang tạm ẩn</option>
                    <option value="spam" <?= ($filter_status === 'spam') ? 'selected' : '' ?>>Đánh dấu Vi phạm / Spam</option>
                    <option value="unreplied" <?= ($filter_status === 'unreplied') ? 'selected' : '' ?>>Chưa có phản hồi QTV</option>
                    <option value="replied" <?= ($filter_status === 'replied') ? 'selected' : '' ?>>Đã có phản hồi QTV</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Tìm kiếm nội dung / khách hàng:</label>
                <input type="text" name="keyword" value="<?= htmlspecialchars($filter_kw) ?>" class="form-control form-control-sm"
                       placeholder="Nhập tên khách, email hoặc nội dung bình luận...">
            </div>

            <div class="col-lg-2 col-md-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm w-100 fw-bold">
                    <i class="bi bi-search me-1"></i> Lọc
                </button>
                <a href="index.php?action=binhluan" class="btn btn-outline-secondary btn-sm" title="Đặt lại bộ lọc">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- BẢNG QUẢN LÝ & PHÂN QUYỀN KIỂM DUYỆT BÌNH LUẬN -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold m-0 text-dark">
                <i class="bi bi-shield-check text-warning me-2"></i> Danh Sách Bình Luận & Quyền Hạn Kiểm Duyệt Của Admin
            </h5>
            <span class="small text-muted">
                Hiển thị <strong><?= count($danhsach_binhluan) ?></strong> bình luận
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 220px;">Sản Phẩm</th>
                        <th style="width: 200px;">Khách Hàng</th>
                        <th>Nội Dung Đánh Giá & Phản Hồi QTV</th>
                        <th style="width: 150px;" class="text-center">Trạng Thái</th>
                        <th style="width: 240px;" class="text-end">Quyền Hạn Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($danhsach_binhluan)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square-dots fs-1 d-block mb-2"></i>
                                Không tìm thấy bình luận nào khớp với bộ lọc hiện tại.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($danhsach_binhluan as $bl):
                            $status = (int)$bl['trang_thai'];
                        ?>
                            <tr class="<?= ($status === 0) ? 'table-warning' : (($status === 2) ? 'table-danger' : '') ?>">
                                <td class="fw-bold text-muted">#<?= $bl['id_binhluan'] ?></td>

                                <!-- Cột Sản phẩm -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../Content/imagetourdien/<?= htmlspecialchars($bl['hinh_anh']) ?>"
                                             alt="" style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                        <div>
                                            <a href="../index.php?action=sanphamchitiet&id=<?= $bl['id_sanpham'] ?>#khuVucBinhLuan"
                                               target="_blank" class="fw-bold text-dark text-decoration-none d-block small">
                                                <?= htmlspecialchars(mb_strimwidth($bl['ten_sanpham'], 0, 48, '...')) ?>
                                            </a>
                                            <span class="badge bg-light text-secondary border mt-1">Mã SP: #<?= $bl['id_sanpham'] ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Cột Khách hàng -->
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($bl['ten_khachhang']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($bl['email']) ?></div>
                                    <div class="mt-1">
                                        <?php if ((int)$bl['da_mua_hang'] === 1): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-patch-check-fill me-1"></i>Đã mua hàng
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Khách quan tâm</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Cột Nội dung bình luận & Phản hồi -->
                                <td>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="text-warning">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i class="<?= ($s <= (int)$bl['so_sao']) ? 'fas' : 'far' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <span class="fw-bold small text-dark">(<?= (int)$bl['so_sao'] ?>/5)</span>
                                        <span class="text-muted small">• <?= date('d/m/Y H:i', strtotime($bl['ngay_binhluan'])) ?></span>
                                        <?php if ((int)$bl['huu_ich'] > 0): ?>
                                            <span class="badge bg-light text-secondary border">
                                                <i class="far fa-thumbs-up me-1"></i><?= (int)$bl['huu_ich'] ?> hữu ích
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="text-dark mb-2" style="line-height: 1.55;">
                                        <?= nl2br(htmlspecialchars($bl['noi_dung'])) ?>
                                    </div>

                                    <!-- Hiển thị Phản hồi của QTV nếu đã có -->
                                    <?php if (!empty($bl['phan_hoi_admin'])): ?>
                                        <div class="p-2 rounded-3 small mt-2" style="background: #fdf6e9; border-left: 3px solid #d4af37;">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong class="text-dark">
                                                    <i class="bi bi-shield-check text-warning me-1"></i>Phản hồi của QTV Mộc Cổ Xưa:
                                                </strong>
                                                <div>
                                                    <?php if (!empty($bl['ngay_phan_hoi'])): ?>
                                                        <span class="text-muted me-2"><?= date('d/m/Y H:i', strtotime($bl['ngay_phan_hoi'])) ?></span>
                                                    <?php endif; ?>
                                                    <a href="index.php?action=binhluan&act=xoa_phan_hoi&id=<?= $bl['id_binhluan'] ?><?= $baseFilterParams ?>"
                                                       class="text-danger text-decoration-none"
                                                       onclick="return confirm('Xóa phản hồi của Quản trị viên tại bình luận này?');"
                                                       title="Xóa phản hồi">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="text-secondary"><?= nl2br(htmlspecialchars($bl['phan_hoi_admin'])) ?></div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Form Trả lời / Sửa phản hồi nhanh ngay dưới dòng (Collapse) -->
                                    <div class="collapse mt-2" id="replyCollapse_<?= $bl['id_binhluan'] ?>">
                                        <div class="p-3 rounded-3 border border-warning" style="background: #fffdf7;">
                                            <form action="index.php?action=binhluan&act=phan_hoi<?= $baseFilterParams ?>" method="POST">
                                                <input type="hidden" name="id_binhluan" value="<?= $bl['id_binhluan'] ?>">
                                                <label class="form-label small fw-bold text-dark mb-1">
                                                    <i class="bi bi-reply-fill text-warning me-1"></i> Phản hồi khách hàng <?= htmlspecialchars($bl['ten_khachhang']) ?>:
                                                </label>
                                                <div class="d-flex flex-wrap gap-1 mb-2">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small"
                                                            onclick="fillReplyTemplate(<?= $bl['id_binhluan'] ?>, 'Mộc Cổ Xưa chân thành cảm ơn quý khách đã tin tưởng sưu tầm và đánh giá sản phẩm! Chúc gia đình mình luôn an khang, thịnh vượng ạ.')">
                                                        + Mẫu Cảm ơn 5 sao
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small"
                                                            onclick="fillReplyTemplate(<?= $bl['id_binhluan'] ?>, 'Dạ xưởng Mộc Cổ Xưa xin ghi nhận góp ý quý báu của mình để nâng cao chất lượng phục vụ tốt hơn nữa ạ. Cảm ơn quý khách!')">
                                                        + Mẫu Ghi nhận góp ý
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small"
                                                            onclick="fillReplyTemplate(<?= $bl['id_binhluan'] ?>, 'Dạ tác phẩm hiện đang có sẵn nguyên mộc tại showroom, mời quý khách liên hệ Hotline/Zalo 0708.362.513 để nghệ nhân quay video cận cảnh gửi mình xem nhé ạ!')">
                                                        + Mẫu Tư vấn mua hàng
                                                    </button>
                                                </div>
                                                <textarea name="phan_hoi_admin" id="replyTextarea_<?= $bl['id_binhluan'] ?>" rows="2" class="form-control form-control-sm mb-2"
                                                          placeholder="Nhập nội dung phản hồi của cửa hàng..."><?= htmlspecialchars($bl['phan_hoi_admin'] ?? '') ?></textarea>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#replyCollapse_<?= $bl['id_binhluan'] ?>">Đóng</button>
                                                    <button type="submit" class="btn btn-sm btn-warning fw-bold">
                                                        <i class="bi bi-send-check me-1"></i> Lưu Phản Hồi
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                                <!-- Cột Trạng thái hiển thị -->
                                <td class="text-center">
                                    <?php if ($status === 1): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                            <i class="bi bi-eye-fill me-1"></i> Đang hiển thị
                                        </span>
                                    <?php elseif ($status === 0): ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning px-3 py-2">
                                            <i class="bi bi-eye-slash-fill me-1"></i> Đang tạm ẩn
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger px-3 py-2">
                                            <i class="bi bi-exclamation-octagon-fill me-1"></i> Vi phạm / Spam
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Cột Quyền hạn Admin -->
                                <td class="text-end">
                                    <div class="d-flex flex-wrap justify-content-end gap-1">
                                        <!-- Nút mở khung Trả lời -->
                                        <button type="button" class="btn btn-sm btn-warning fw-semibold"
                                                data-bs-toggle="collapse" data-bs-target="#replyCollapse_<?= $bl['id_binhluan'] ?>"
                                                title="Trả lời hoặc sửa phản hồi QTV">
                                            <i class="bi bi-reply-fill"></i> Trả lời
                                        </button>

                                        <!-- Nút Ẩn / Hiện nhanh -->
                                        <?php if ($status === 1): ?>
                                            <a href="index.php?action=binhluan&act=doi_trang_thai&id=<?= $bl['id_binhluan'] ?>&status=0<?= $baseFilterParams ?>"
                                               class="btn btn-sm btn-outline-dark" title="Tạm ẩn bình luận này ngoài trang khách">
                                                <i class="bi bi-eye-slash"></i> Ẩn
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?action=binhluan&act=doi_trang_thai&id=<?= $bl['id_binhluan'] ?>&status=1<?= $baseFilterParams ?>"
                                               class="btn btn-sm btn-outline-success" title="Duyệt hiển thị công khai">
                                                <i class="bi bi-eye"></i> Duyệt hiện
                                            </a>
                                        <?php endif; ?>

                                        <!-- Dropdown thêm quyền kiểm duyệt nâng cao -->
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="bi bi-gear"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                <li>
                                                    <button type="button" class="dropdown-item small"
                                                            onclick="openEditCommentAdminModal(<?= $bl['id_binhluan'] ?>, <?= (int)$bl['so_sao'] ?>, <?= (int)$bl['trang_thai'] ?>, '<?= htmlspecialchars(addslashes($bl['noi_dung']), ENT_QUOTES) ?>')">
                                                        <i class="bi bi-pencil-square text-primary me-2"></i> Chỉnh sửa nội dung / số sao
                                                    </button>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item small" href="index.php?action=binhluan&act=toggle_verified&id=<?= $bl['id_binhluan'] ?><?= $baseFilterParams ?>">
                                                        <i class="bi bi-patch-check text-success me-2"></i>
                                                        <?= ((int)$bl['da_mua_hang'] === 1) ? 'Gỡ nhãn "Đã mua hàng"' : 'Gắn nhãn "Đã mua hàng"' ?>
                                                    </a>
                                                </li>
                                                <?php if ($status !== 2): ?>
                                                    <li>
                                                        <a class="dropdown-item small text-warning" href="index.php?action=binhluan&act=doi_trang_thai&id=<?= $bl['id_binhluan'] ?>&status=2<?= $baseFilterParams ?>">
                                                            <i class="bi bi-shield-exclamation me-2"></i> Đánh dấu Vi phạm / Spam
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item small text-danger fw-bold"
                                                       href="index.php?action=binhluan&act=xoa&id=<?= $bl['id_binhluan'] ?><?= $baseFilterParams ?>"
                                                       onclick="return confirm('Xóa vĩnh viễn bình luận #<?= $bl['id_binhluan'] ?>?');">
                                                        <i class="bi bi-trash3 me-2"></i> Xóa vĩnh viễn bình luận
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- MODAL CHỈNH SỬA BÌNH LUẬN DÀNH CHO ADMIN -->
<div class="modal fade" id="adminEditCommentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="index.php?action=binhluan&act=sua_binhluan<?= $baseFilterParams ?>" method="POST">
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title fw-bold text-warning">
                        <i class="bi bi-pencil-square me-2"></i> Biên Tập & Kiểm Duyệt Nội Dung Bình Luận
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_binhluan" id="modalEditIdBl" value="">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Số sao đánh giá:</label>
                            <select name="so_sao" id="modalEditSao" class="form-select">
                                <option value="5">5 Sao (★★★★★)</option>
                                <option value="4">4 Sao (★★★★☆)</option>
                                <option value="3">3 Sao (★★★☆☆)</option>
                                <option value="2">2 Sao (★★☆☆☆)</option>
                                <option value="1">1 Sao (★☆☆☆☆)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Trạng thái hiển thị:</label>
                            <select name="trang_thai" id="modalEditTrangThai" class="form-select">
                                <option value="1">Hiển thị công khai</option>
                                <option value="0">Tạm ẩn</option>
                                <option value="2">Vi phạm / Spam</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nội dung bình luận:</label>
                        <textarea name="noi_dung" id="modalEditNoiDung" rows="4" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4">Lưu Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function fillReplyTemplate(idBl, text) {
        const ta = document.getElementById('replyTextarea_' + idBl);
        if (ta) {
            ta.value = text;
            ta.focus();
        }
    }

    function openEditCommentAdminModal(idBl, soSao, trangThai, noiDung) {
        document.getElementById('modalEditIdBl').value = idBl;
        document.getElementById('modalEditSao').value = soSao;
        document.getElementById('modalEditTrangThai').value = trangThai;
        document.getElementById('modalEditNoiDung').value = noiDung;
        const modal = new bootstrap.Modal(document.getElementById('adminEditCommentModal'));
        modal.show();
    }
</script>

