<?php
// Đăng nhập và đăng xuất.
class AuthController extends Controller
{
    // Địa chỉ: /auth/login
    //   Mở trang (GET)  -> hiện form đăng nhập
    //   Bấm nút (POST)  -> kiểm tra tài khoản, đúng thì vào trang của vai trò
    public function login()
    {
        // Đã đăng nhập rồi thì không cần thấy form nữa
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_verify()) {
                flash('danger', 'Phiên làm việc đã hết hạn. Vui lòng thử lại.');
                $this->redirect('auth/login');
            }

            $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

            if ($username === '' || $password === '') {
                set_old_username($username);
                flash('danger', 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.');
                $this->redirect('auth/login');
            }

            $result = Auth::attempt($username, $password);
            if (is_string($result)) {              // chuỗi = thông báo lỗi
                set_old_username($username);
                flash('danger', $result);
                $this->redirect('auth/login');
            }

            Auth::login($result);
            if (!empty($result['must_change_password'])) {
                $this->redirect('auth/change-password');
            }
            $this->redirect(Auth::homeFor(Auth::role()));
        }

        $this->render('auth/login', ['pageTitle' => 'Đăng nhập'], true);
    }

    public function changePassword()
    {
        $this->requireLogin();
        $this->render('auth/change-password', ['pageTitle' => 'Đổi mật khẩu']);
    }

    public function savePassword()
    {
        $user = $this->requireLogin();
        $this->requirePost();
        $account = User::find($user['id']);
        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $confirmation = is_string($_POST['password_confirmation'] ?? null) ? $_POST['password_confirmation'] : '';
        if (!$account || !password_verify($current, $account['password_hash'])) {
            flash('danger', 'Mật khẩu hiện tại không chính xác.');
            $this->redirect('auth/change-password');
        }
        if (strlen($password) < 8 || strlen($password) > 72 || $password !== $confirmation) {
            flash('danger', 'Mật khẩu mới phải dài 8–72 ký tự và hai ô mật khẩu phải khớp nhau.');
            $this->redirect('auth/change-password');
        }
        if (password_verify($password, $account['password_hash'])) {
            flash('warning', 'Mật khẩu mới phải khác mật khẩu hiện tại.');
            $this->redirect('auth/change-password');
        }
        User::updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
        Auth::markPasswordChanged();
        flash('success', 'Đã đổi mật khẩu. Tài khoản của bạn hiện đã được bảo vệ tốt hơn.');
        $this->redirect(Auth::homeFor($user['role']));
    }

    // Địa chỉ: /auth/logout (chỉ nhận POST từ nút "Đăng xuất")
    public function logout()
    {
        $this->requirePost();
        Auth::logout();
        flash('success', 'Bạn đã đăng xuất. Hẹn gặp lại!');
        $this->redirect('auth/login');
    }
}
