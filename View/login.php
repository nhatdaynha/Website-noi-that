<!-- FORM ĐĂNG NHẬP (login.php) -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid var(--border-wood) !important;">
                <div class="py-4 text-center text-white" style="background: linear-gradient(135deg, #2b170c 0%, #4a2512 100%); border-bottom: 3px solid var(--gold-accent);">
                    <img src="Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="mx-auto mb-2 d-block" style="width: 56px; height: 56px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                    <h3 class="font-serif text-white m-0">Đăng Nhập Thành Viên</h3>
                    <p class="text-warning small m-0 mt-1">Tham gia sàn đấu giá & mua sắm nội thất cổ</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            <i class="bi bi-check-circle-fill me-1"></i> <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?action=login&act=login_action" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small">Tài khoản Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" placeholder="Nhập địa chỉ email của bạn" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-bold text-dark small">Mật khẩu</label>
                                <a href="index.php?action=forget" class="small text-warning text-decoration-none">Quên mật khẩu?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="mat_khau" class="form-control border-start-0" placeholder="Nhập mật khẩu của bạn" required>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="rememberMe" checked>
                            <label class="form-check-label small text-muted" for="rememberMe">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>

                        <button type="submit" class="btn w-100 py-2 fw-bold text-dark rounded-pill" style="background: linear-gradient(135deg, var(--gold-accent) 0%, var(--gold-dark) 100%); box-shadow: var(--shadow-gold);">
                            <i class="bi bi-box-arrow-in-right me-1"></i> ĐĂNG NHẬP
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted small mb-0">Chưa có tài khoản? 
                            <a href="index.php?action=registration" class="text-warning fw-bold text-decoration-none">Đăng ký tài khoản mới</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
