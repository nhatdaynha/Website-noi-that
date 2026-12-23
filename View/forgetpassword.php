<!-- QUÊN MẬT KHẨU (forgetpassword.php) -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
                <div class="text-center mb-4">
                    <img src="Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="mx-auto mb-3 d-block" style="width: 60px; height: 60px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                    <h3 class="font-serif text-dark mb-1">Khôi Phục Mật Khẩu</h3>
                    <p class="text-muted small">Nhập email của bạn để nhận hướng dẫn cấp lại mật khẩu</p>
                </div>

                <?php if (isset($msg)): ?>
                    <div class="alert alert-info rounded-3 py-2 small mb-3"><?= htmlspecialchars($msg) ?></div>
                <?php endif; ?>

                <?php if (isset($error_msg)): ?>
                    <div class="alert alert-danger rounded-3 py-2 small mb-3"><?= htmlspecialchars($error_msg) ?></div>
                <?php endif; ?>

                <form action="index.php?action=forget&act=forget_action" method="POST">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Email đăng ký:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-warning"></i></span>
                            <input type="email" name="email" class="form-control border-start-0" placeholder="Nhập địa chỉ email đăng ký..." required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 rounded-pill text-dark mb-3">
                        <i class="fas fa-paper-plane me-1"></i> GỬI YÊU CẦU KHÔI PHỤC
                    </button>

                    <div class="text-center text-muted small">
                        <a href="index.php?action=login" class="text-secondary"><i class="fas fa-arrow-left me-1"></i> Quay lại trang Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
