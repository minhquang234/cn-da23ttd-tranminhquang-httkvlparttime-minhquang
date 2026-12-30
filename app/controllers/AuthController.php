<?php
class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::user()) redirect('');
        $this->render('auth/login', ['title' => 'Đăng nhập']);
    }

    public function login(): void
    {
        $this->post();
        $email = mb_strtolower($this->str('email'));

        // Chống dò mật khẩu: sai 5 lần thì chờ 60 giây
        $lock = $_SESSION['login_lock'] ?? ['n' => 0, 'until' => 0];
        if ($lock['until'] > time()) {
            flash('danger', 'Bạn nhập sai quá nhiều lần. Vui lòng thử lại sau ' . ($lock['until'] - time()) . ' giây.');
            redirect('login');
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($this->str('password'), $user['password_hash'])) {
            $lock['n']++;
            if ($lock['n'] >= 5) { $lock = ['n' => 0, 'until' => time() + 60]; }
            $_SESSION['login_lock'] = $lock;
            old_set(['email' => $email]);
            flash('danger', 'Email hoặc mật khẩu không đúng.');
            redirect('login');
        }
        if ($user['status'] !== 'active') {
            flash('danger', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
            redirect('login');
        }

        unset($_SESSION['login_lock']);
        old_clear();
        Auth::login($user);
        flash('success', 'Xin chào ' . $user['full_name'] . '!');

        $intended = $_SESSION['intended'] ?? null;
        unset($_SESSION['intended']);
        if ($user['role'] === 'admin')    redirect('admin');
        if ($user['role'] === 'employer') redirect('employer');
        redirect($intended && $intended[0] === '/' && strpos($intended, '//') !== 0 ? $intended : '');
    }

    public function showRegister(): void
    {
        if (Auth::user()) redirect('');
        $this->render('auth/register', ['title' => 'Đăng ký', 'role' => ($_GET['role'] ?? '') === 'employer' ? 'employer' : 'student']);
    }

    public function register(): void
    {
        $this->post();
        $role = $this->str('role') === 'employer' ? 'employer' : 'student';
        $d = [
            'role'         => $role,
            'full_name'    => $this->str('full_name'),
            'email'        => mb_strtolower($this->str('email')),
            'phone'        => $this->str('phone'),
            'password'     => $_POST['password'] ?? '',
            'company_name' => $this->str('company_name'),
        ];
        $errors = [];
        if (mb_strlen($d['full_name']) < 2 || mb_strlen($d['full_name']) > 100) $errors[] = 'Họ tên phải từ 2 đến 100 ký tự.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
        elseif (User::findByEmail($d['email'])) $errors[] = 'Email này đã được đăng ký.';
        if ($d['phone'] !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $d['phone'])) $errors[] = 'Số điện thoại không hợp lệ.';
        if (strlen($d['password']) < 6) $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        if ($d['password'] !== ($_POST['password2'] ?? '')) $errors[] = 'Mật khẩu nhập lại không khớp.';
        if ($role === 'employer' && mb_strlen($d['company_name']) < 2) $errors[] = 'Vui lòng nhập tên cơ sở / doanh nghiệp.';

        if ($errors) {
            old_set($_POST);
            foreach ($errors as $err) flash('danger', $err);
            redirect('register?role=' . $role);
        }

        $id = User::create($d);
        old_clear();
        Auth::login(User::find($id));
        flash('success', 'Đăng ký thành công! Hãy hoàn thiện hồ sơ của bạn.');
        redirect($role === 'employer' ? 'employer/profile' : 'profile');
    }

    public function logout(): void
    {
        $this->post();
        Auth::logout();
        session_start();
        flash('info', 'Bạn đã đăng xuất.');
        redirect('');
    }
}
