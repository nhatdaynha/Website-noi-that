<!-- ĐẶT LẠI MẬT KHẨU (resetpw.php) -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #ffffff;">
                <div class="text-center mb-4">
                    <img src="Content/imagetourdien/logo.png" alt="Mộc Cổ Xưa Logo" class="mx-auto mb-3 d-block" style="width: 60px; height: 60px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                    <h3 class="font-serif text-dark mb-1">Thiết Lập Mật Khẩu Mới</h3>
                    <p class="text-muted small">Nhập mật khẩu mới an toàn cho tài khoản của bạn</p>
                </div>

                <?php if (isset($error_msg)): ?>
                    <div class="alert alert-danger rounded-3 py-2 small mb-3"><?= htmlspecialchars($error_msg) ?></div>
                <?php endif; ?>

                <form action="index.php?action=forget&act=reset_action" method="POST">
                    <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Mật khẩu mới:</label>
                        <input type="password" name="mat_khau_moi" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Nhập lại mật khẩu mới:</label>
                        <input type="password" name="xac_nhan_mat_khau" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 rounded-pill text-dark mb-3">
                        <i class="fas fa-save me-1"></i> LƯU MẬT KHẨU MỚI
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
