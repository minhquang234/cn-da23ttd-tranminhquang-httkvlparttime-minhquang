<?php
/** Đăng nhập / đăng xuất / lấy người dùng hiện tại (lưu trong $_SESSION). */
class Auth
{
    private static ?array $cache = null;

    public static function user(): ?array
    {
        if (self::$cache === null && !empty($_SESSION['uid'])) {
            $u = User::find((int)$_SESSION['uid']);
            // tài khoản bị khóa hoặc đã xóa thì coi như chưa đăng nhập
            if ($u && $u['status'] === 'active') {
                self::$cache = $u;
                Presence::touch((int)$u['id']);   // ghi nhận đang hoạt động
            } else {
                unset($_SESSION['uid']);
            }
        }
        return self::$cache;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);   // chống session fixation
        $_SESSION['uid'] = (int)$user['id'];
        self::$cache = null;
        unset($_SESSION['seen_at']);
        Presence::touch((int)$user['id']);   // vừa đăng nhập = đang hoạt động
    }

    public static function logout(): void
    {
        if (!empty($_SESSION['uid'])) Presence::leave((int)$_SESSION['uid']);
        $_SESSION = [];
        session_destroy();
        self::$cache = null;
    }

    public static function is(string $role): bool
    {
        $u = self::user();
        return $u !== null && $u['role'] === $role;
    }
}
