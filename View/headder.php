<?php
// Khởi tạo giỏ hàng nếu cần
$giohangModel = new giohang();
$cart_count = $giohangModel->getCount();
$loaiModel = new loaisanpham();
$menu_categories = $loaiModel->getLoai();
$thongtinModel = new thongtin();
$shop_info = $thongtinModel->getThongTinChinh();
$current_action = $_GET['action'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($shop_info['ten_tiem']) ?> - Sàn Bán & Đấu Giá Đồ Nội Thất Gỗ Quý</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="Content/imagetourdien/logo.png" type="image/x-icon">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FontAwesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom Theme CSS -->
    <link rel="stylesheet" href="Content/CSS/Tour.css">
</head>
<body>
    <!-- Top Progress Bar (Lướt nhẹ dát vàng khi chuyển trang, không chặn trang) -->
    <div id="topProgressBar"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bar = document.getElementById('topProgressBar');
            if (bar) {
                bar.style.width = '35%';
                setTimeout(() => { bar.style.width = '100%'; }, 40);
                setTimeout(() => { bar.style.opacity = '0'; }, 220);
                setTimeout(() => { bar.style.width = '0%'; bar.style.opacity = '1'; }, 550);
            }
        });
        window.addEventListener('beforeunload', function() {
            const bar = document.getElementById('topProgressBar');
            if (bar) {
                bar.style.opacity = '1';
                bar.style.width = '65%';
            }
        });
    </script>

    <!-- TOP BAR -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-gem text-warning me-1"></i> Tinh hoa Đồ Gỗ Quý - Bảo tồn Di sản Cổ xưa</span>
                <span><i class="bi bi-telephone-fill text-warning me-1"></i> Hotline: <strong><?= htmlspecialchars($shop_info['hotline']) ?></strong></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="index.php?action=contact"><i class="bi bi-geo-alt-fill text-warning me-1"></i> Showroom: <?= htmlspecialchars($shop_info['dia_chi']) ?></a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-white">Xin chào, <strong class="text-warning"><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                <?php else: ?>
                    <a href="index.php?action=login"><i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập</a>
                    <a href="index.php?action=registration"><i class="bi bi-person-plus me-1"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-xl navbar-custom sticky-top">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand navbar-brand-logo me-3" href="index.php?action=home">
                <img src="Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="brand-logo-img">
                <div class="brand-text">
                    <h1>MỘC CỔ XƯA</h1>
                    <span>Nội Thất & Sàn Đấu Giá</span>
                </div>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler text-white border-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <i class="bi bi-list fs-3 text-warning"></i>
            </button>

            <!-- Navbar Links & Search -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 d-flex align-items-xl-center">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?= ($current_action === 'home') ? 'active' : '' ?>" href="index.php?action=home">
                            <i class="bi bi-house-door me-1"></i> Trang Chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?= ($current_action === 'daugia' || $current_action === 'daugiachitiet') ? 'active' : '' ?>" href="index.php?action=daugia">
                            <i class="fa-solid fa-gavel text-warning me-1"></i> Sàn Đấu Giá <span class="nav-badge-live">Live</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?= ($current_action === 'sanpham' || $current_action === 'sanphamchitiet') ? 'active' : '' ?>" href="index.php?action=sanpham">
                            <i class="bi bi-bag-check me-1"></i> Mua Ngay
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-link-custom dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-grid me-1"></i> Danh Mục
                        </a>
                        <ul class="dropdown-menu shadow-lg border-0" style="background: #2b170c;">
                            <?php foreach ($menu_categories as $cat): ?>
                                <li>
                                    <a class="dropdown-item text-white py-2" href="index.php?action=sanpham&id_loai=<?= $cat['id_loai'] ?>">
                                        <i class="bi bi-chevron-right text-warning me-2"></i> <?= htmlspecialchars($cat['ten_loai']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?= ($current_action === 'contact') ? 'active' : '' ?>" href="index.php?action=contact">
                            <i class="bi bi-envelope me-1"></i> Liên Hệ
                        </a>
                    </li>
                </ul>

                <!-- Search Form -->
                <form class="search-form-custom me-xl-3 my-2 my-xl-0" action="index.php" method="GET">
                    <input type="hidden" name="action" value="sanpham">
                    <input type="text" name="keyword" class="search-input-custom" placeholder="Tìm trường kỷ, sập gụ, ODO..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                    <button type="submit" class="search-btn-custom"><i class="bi bi-search"></i></button>
                </form>

                <!-- Actions: Cart & User -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <!-- Cart Button -->
                    <a href="index.php?action=cart" class="header-action-btn" title="Xem giỏ hàng">
                        <i class="bi bi-bag"></i>
                        <span class="d-none d-xxl-inline">Giỏ hàng</span>
                        <span class="cart-count-badge"><?= $cart_count ?></span>
                    </a>

                    <!-- User Menu -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <button class="header-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="background: #2b170c;">
                                <li>
                                    <a class="dropdown-item text-white py-2" href="index.php?action=profile">
                                        <i class="bi bi-person-gear text-warning me-2"></i> Tài khoản của tôi
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-white py-2" href="index.php?action=profile&tab=auctions">
                                        <i class="fa-solid fa-gavel text-warning me-2"></i> Lịch sử đấu giá
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-white py-2" href="index.php?action=profile&tab=orders">
                                        <i class="bi bi-receipt text-warning me-2"></i> Đơn hàng đã mua
                                    </a>
                                </li>
                                <?php if (isset($_SESSION['user_role']) && (int)$_SESSION['user_role'] === 1): ?>
                                    <li><hr class="dropdown-divider bg-secondary"></li>
                                    <li>
                                        <a class="dropdown-item text-warning py-2 fw-semibold" href="Admin2/index.php" target="_blank">
                                            <i class="bi bi-shield-lock me-2"></i> Quản trị viên
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider bg-secondary"></li>
                                <li>
                                    <a class="dropdown-item text-danger py-2" href="index.php?action=login&act=logout">
                                        <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="index.php?action=login" class="header-action-btn">
                            <i class="bi bi-person"></i>
                            <span>Đăng nhập</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main>
