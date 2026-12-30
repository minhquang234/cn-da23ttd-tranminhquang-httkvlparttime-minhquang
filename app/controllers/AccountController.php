<?php
/** Thông tin tài khoản chung cho mọi vai trò: đổi tên, SĐT, mật khẩu. */
class AccountController extends Controller
{
    public function edit(): void
    {
        $this->requireLogin();
        $this->render('auth/account', ['title' => 'Tài khoản của tôi']);
    }

    public function update(): void
    {
        $user = $this->requireLogin();
        $this->post();
        $name  = $this->str('full_name');
        $phone = $this->str('phone');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            flash('danger', 'Họ tên phải từ 2 đến 100 ký tự.'); redirect('account');
        }
        if ($phone !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone)) {
            flash('danger', 'Số điện thoại không hợp lệ.'); redirect('account');
        }
        User::updateBasic($user['id'], $name, $phone);
        flash('success', 'Đã cập nhật thông tin tài khoản.');
        redirect('account');
    }

    public function password(): void
    {
        $user = $this->requireLogin();
        $this->post();
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($_POST['old_password'] ?? '', $user['password_hash'])) {
            flash('danger', 'Mật khẩu hiện tại không đúng.');
        } elseif (strlen($new) < 6) {
            flash('danger', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
        } elseif ($new !== ($_POST['new_password2'] ?? '')) {
            flash('danger', 'Mật khẩu nhập lại không khớp.');
        } else {
            User::updatePassword($user['id'], $new);
            flash('success', 'Đã đổi mật khẩu.');
        }
        redirect('account');
    }
}
