<?php

class Presence
{
    public const ONLINE_SECONDS = 180;

    /** Ghi nhận người dùng vừa hoạt động. Tự thêm cột last_seen_at nếu CSDL cũ chưa có. */
    public static function touch(int $userId): void
    {
        $now = time();
        if (($_SESSION['seen_at'] ?? 0) > $now - 60) return;
        $stamp = date('Y-m-d H:i:s', $now);   // dùng giờ của PHP (không dùng NOW() của MySQL) để không lệch múi giờ
        try {
            Database::run('UPDATE users SET last_seen_at = ? WHERE id = ?', [$stamp, $userId]);
            $_SESSION['seen_at'] = $now;
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) !== 1054) return;      // 1054 = chưa có cột
            try {
                Database::run('ALTER TABLE users ADD COLUMN last_seen_at DATETIME NULL');
                Database::run('UPDATE users SET last_seen_at = ? WHERE id = ?', [$stamp, $userId]);
                $_SESSION['seen_at'] = $now;
            } catch (Throwable $e2) { /* bỏ qua: không để lỗi phụ làm hỏng trang */ }
        }
    }

    /** Đăng xuất: lùi mốc về quá ngưỡng online để hiện ngoại tuyến ngay. */
    public static function leave(int $userId): void
    {
        try {
            Database::run('UPDATE users SET last_seen_at = ? WHERE id = ?',
                [date('Y-m-d H:i:s', time() - self::ONLINE_SECONDS - 1), $userId]);
        } catch (Throwable $e) { }
    }

    /** ['online' => bool, 'text' => 'Đang hoạt động' | 'Hoạt động 5 phút trước' | 'Chưa hoạt động'] */
    public static function describe(?string $lastSeen): array
    {
        if (!$lastSeen) return ['online' => false, 'text' => 'Chưa hoạt động'];
        if (time() - strtotime($lastSeen) <= self::ONLINE_SECONDS) return ['online' => true, 'text' => 'Đang hoạt động'];
        return ['online' => false, 'text' => 'Hoạt động ' . time_ago($lastSeen)];
    }
}
