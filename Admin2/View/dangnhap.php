<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị Hệ Thống - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="Content/CSS/admin_style.css">
    <style>
        body {
            background: linear-gradient(135deg, #1b100a 0%, #3d2112 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-admin-gold {
            background: linear-gradient(135deg, #d4af37 0%, #a8841a 100%);
            color: #1b100a;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }
        .btn-admin-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.45);
            color: #000000;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5" style="background: #ffffff;">
                <div class="text-center mb-4">
                    <img src="../Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="mx-auto mb-3" style="width: 70px; height: 70px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                    <h3 class="font-serif text-dark mb-1">Cổng Quản Trị Hệ Thống</h3>
                    <p class="text-muted small">Đăng nhập tài khoản Quản trị viên</p>
                </div>

                <?php if (isset($error_msg)): ?>
                    <div class="alert alert-danger rounded-3 py-2 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error_msg) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?action=dangnhap&act=login_action" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Email Quản Trị:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-warning"></i></span>
                            <input type="email" name="email" class="form-control border-start-0" placeholder="Nhập email quản trị" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Mật khẩu:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-warning"></i></span>
                            <input type="password" name="mat_khau" class="form-control border-start-0" placeholder="Nhập mật khẩu quản trị" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-admin-gold w-100 fw-bold py-2 rounded-pill mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> ĐĂNG NHẬP ADMIN
                    </button>

                    <div class="text-center">
                        <a href="../index.php" class="text-muted small"><i class="bi bi-arrow-left me-1"></i> Quay lại trang chủ website</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
