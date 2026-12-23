<!-- TRANG ĐĂNG KÝ (registration.php) -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                <div class="py-4 text-center text-white" style="background: linear-gradient(135deg, #2b170c 0%, #4a2512 100%); border-bottom: 3px solid var(--gold-accent);">
                    <img src="Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="mx-auto mb-2 d-block" style="width: 56px; height: 56px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                    <h3 class="font-serif text-white m-0">Đăng Ký Tài Khoản</h3>
                    <p class="text-warning small m-0 mt-1">Tham gia sàn đấu giá & mua sắm đồ nội thất cổ</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error_msg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?action=registration&act=register_action" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Họ và tên <span class="text-danger">*</span>:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="ten_khachhang" class="form-control border-start-0" placeholder="Nhập họ và tên của bạn" value="<?= htmlspecialchars($_POST['ten_khachhang'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Địa chỉ Email <span class="text-danger">*</span>:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" placeholder="Nhập địa chỉ email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Mật khẩu <span class="text-danger">*</span>:</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="mat_khau" class="form-control border-start-0" placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Xác nhận mật khẩu <span class="text-danger">*</span>:</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-check text-muted"></i></span>
                                    <input type="password" name="xac_nhan_mat_khau" class="form-control border-start-0" placeholder="Nhập lại mật khẩu" required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Số điện thoại:</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                                    <input type="tel" name="dien_thoai" class="form-control border-start-0" placeholder="Nhập số điện thoại liên hệ" value="<?= htmlspecialchars($_POST['dien_thoai'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Địa chỉ nhận hàng:</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                                    <input type="text" name="dia_chi" class="form-control border-start-0" placeholder="Nhập địa chỉ nhận hàng" value="<?= htmlspecialchars($_POST['dia_chi'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required checked>
                            <label class="form-check-label small text-muted" for="agreeTerms">
                                Tôi đồng ý với <a href="#" class="text-warning text-decoration-none">Điều khoản sử dụng</a> & Chính sách bảo mật.
                            </label>
                        </div>

                        <button type="submit" class="btn w-100 py-2 fw-bold text-dark rounded-pill" style="background: linear-gradient(135deg, var(--gold-accent) 0%, var(--gold-dark) 100%); box-shadow: var(--shadow-gold);">
                            <i class="bi bi-person-check me-1"></i> ĐĂNG KÝ TÀI KHOẢN
                        </button>

                        <div class="text-center text-muted small mt-4 pt-3 border-top">
                            Đã có tài khoản? <a href="index.php?action=login" class="fw-bold text-warning text-decoration-none">Đăng nhập ngay</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
