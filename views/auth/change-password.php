<div class="auth-wrap">
    <section class="auth-panel w-100">
        <div class="auth-card">
            <div class="brand-logo mb-3">RL</div>
            <h1 class="auth-title">Bảo vệ tài khoản của bạn</h1>
            <p class="text-muted mb-4">Đây là lần đăng nhập đầu tiên hoặc mật khẩu vừa được đặt lại. Hãy tạo mật khẩu mới để tiếp tục.</p>
            <form method="post" action="<?= e(url('auth/save-password')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mật khẩu mới</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <div class="form-text">Tối thiểu 8 ký tự.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Nhập lại mật khẩu mới</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-brand btn-lg w-100">Đổi mật khẩu và tiếp tục</button>
            </form>
        </div>
    </section>
</div>
