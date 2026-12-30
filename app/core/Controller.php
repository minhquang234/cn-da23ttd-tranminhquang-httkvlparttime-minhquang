<?php
/** Lớp cha của mọi controller: render view, kiểm tra đăng nhập/quyền, đọc input. */
class Controller
{
    /** Hiển thị view bên trong layout chung (header + footer). */
    public function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        $user = Auth::user();
        ob_start();
        require APP . "/views/$view.php";
        $content = ob_get_clean();
        require APP . "/views/layouts/$layout.php";
    }

    protected function requireLogin(): array
    {
        $user = Auth::user();
        if (!$user) {
            flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
            $_SESSION['intended'] = request_path();
            redirect('login');
        }
        return $user;
    }

    protected function requireRole(string $role): array
    {
        $user = $this->requireLogin();
        if ($user['role'] !== $role) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Không có quyền truy cập']);
            exit;
        }
        return $user;
    }

    protected function post(): void
    {
        csrf_check();
    }

    /** Lấy chuỗi từ $_POST/$_GET đã trim. */
    protected function str(string $key, string $from = 'post'): string
    {
        $src = $from === 'post' ? $_POST : $_GET;
        $v = $src[$key] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    protected function int(string $key, string $from = 'post'): int
    {
        return (int)$this->str($key, $from);
    }

    protected function notFound(): void
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Không tìm thấy']);
        exit;
    }
}
