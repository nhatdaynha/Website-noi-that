<?php
$admin_action = $_GET['action'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Trị - Mộc Cổ & Đấu Giá (Admin2)</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../Content/imagetourdien/logo.png" type="image/x-icon">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FontAwesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Admin Style -->
    <link rel="stylesheet" href="Content/CSS/admin_style.css">
</head>
<body>

<div class="admin-wrapper">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <img src="../Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" style="width: 44px; height: 44px; object-fit: contain; border-radius: 50%; box-shadow: var(--admin-shadow-gold);">
            <div class="admin-brand-title">
                <h4>ADMIN PANEL</h4>
                <span>Mộc Cổ & Đấu Giá</span>
            </div>
        </div>

        <ul class="admin-nav">
            <li class="admin-nav-item">
                <a href="index.php?action=dashboard" class="admin-nav-link <?= ($admin_action === 'dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> Bảng Điều Khiển
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=hanghoa" class="admin-nav-link <?= ($admin_action === 'hanghoa' || $admin_action === 'edithanghoa') ? 'active' : '' ?>">
                    <i class="bi bi-box-seam"></i> Quản Lý Sản Phẩm
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=loaisanpham" class="admin-nav-link <?= ($admin_action === 'loaisanpham' || $admin_action === 'addloaisanpham' || $admin_action === 'editloaisanpham') ? 'active' : '' ?>">
                    <i class="bi bi-grid-3x3-gap"></i> Danh Mục Đồ Gỗ
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=daugia" class="admin-nav-link <?= (($admin_action === 'daugia' && (!isset($_GET['tab']) || $_GET['tab'] === 'sessions')) || $admin_action === 'daugia_detail') ? 'active' : '' ?>">
                    <i class="fa-solid fa-gavel text-warning"></i> Quản Lý Đấu Giá
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=daugia&tab=bidders" class="admin-nav-link <?= ($admin_action === 'daugia' && isset($_GET['tab']) && ($_GET['tab'] === 'bidders' || $_GET['tab'] === 'all_bids')) ? 'active' : '' ?>">
                    <i class="bi bi-clock-history text-warning"></i> Lịch Sử Người Đấu Giá
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=hoadon" class="admin-nav-link <?= ($admin_action === 'hoadon' || $admin_action === 'chitiethoadon') ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i> Quản Lý Đơn Hàng
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=khachhang" class="admin-nav-link <?= ($admin_action === 'khachhang') ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Quản Lý Khách Hàng
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=binhluan" class="admin-nav-link <?= ($admin_action === 'binhluan') ? 'active' : '' ?>">
                    <i class="bi bi-chat-dots-fill text-warning"></i> Quản Lý Bình Luận
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=thongke" class="admin-nav-link <?= ($admin_action === 'thongke') ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line"></i> Báo Cáo Thống Kê
                </a>
            </li>
            <li class="admin-nav-item">
                <a href="index.php?action=thongtin" class="admin-nav-link <?= ($admin_action === 'thongtin') ? 'active' : '' ?>">
                    <i class="bi bi-geo-alt-fill text-warning"></i> Thông Tin Showroom
                </a>
            </li>
            <li class="admin-nav-item mt-3 pt-3 border-top border-secondary">
                <a href="../index.php" class="admin-nav-link text-warning" target="_blank">
                    <i class="bi bi-box-arrow-up-right text-warning"></i> Xem Trang Khách Hàng
                </a>
            </li>
        </ul>

        <div class="admin-sidebar-footer">
            <div class="d-flex justify-content-between align-items-center">
                <span>Phiên bản v2.5 MVC</span>
                <a href="index.php?action=dangnhap&act=logout" class="text-danger" title="Đăng xuất"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <!-- TOPBAR -->
        <header class="admin-topbar">
            <div class="admin-topbar-title">
                <h3 class="font-serif">
                    <?php
                        switch ($admin_action) {
                            case 'dashboard': echo 'Tổng Quan Hệ Thống'; break;
                            case 'hanghoa': case 'edithanghoa': echo 'Quản Lý Sản Phẩm Nội Thất'; break;
                            case 'loaisanpham': case 'addloaisanpham': case 'editloaisanpham': echo 'Quản Lý Danh Mục'; break;
                            case 'daugia': case 'daugia_detail': echo 'Quản Lý Sàn Đấu Giá'; break;
                            case 'hoadon': case 'chitiethoadon': echo 'Quản Lý Đơn Hàng & Vận Chuyển'; break;
                            case 'khachhang': echo 'Quản Lý Người Dùng'; break;
                            case 'binhluan': echo 'Quản Lý & Kiểm Duyệt Bình Luận Sản Phẩm'; break;
                            case 'thongke': echo 'Báo Cáo Doanh Thu & Thống Kê'; break;
                            case 'thongtin': echo 'Quản Lý Thông Tin Showroom & Cửa Hàng'; break;
                            default: echo 'Quản Trị Hệ Thống';
                        }
                    ?>
                </h3>
            </div>
            <div class="admin-user-menu">
                <span class="text-muted small">Xin chào, <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Quản Trị Viên') ?></strong></span>
                <div class="admin-avatar">AD</div>
                <a href="index.php?action=dangnhap&act=logout" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
                </a>
            </div>
        </header>

        <div class="admin-content-body">
