<?php
/** Nhắn tin giữa người tìm việc và nhà tuyển dụng (bảng conversations + messages). */
class Chat
{
    /** Một cuộc trò chuyện kèm thông tin 2 phía và tin tuyển dụng liên quan. */
    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT c.*, j.title AS job_title, ep.company_name, us.full_name AS student_name, ue.full_name AS employer_name,
                    us.last_seen_at AS student_seen, ue.last_seen_at AS employer_seen
             FROM conversations c
             JOIN jobs j ON j.id = c.job_id
             JOIN employer_profiles ep ON ep.user_id = c.employer_id
             JOIN users us ON us.id = c.student_id
             JOIN users ue ON ue.id = c.employer_id
             WHERE c.id = ?', [$id]
        );
    }

    /** Người dùng có tham gia cuộc trò chuyện này không (kiểm tra quyền). */
    public static function isMember(array $conv, int $userId): bool
    {
        return (int)$conv['student_id'] === $userId || (int)$conv['employer_id'] === $userId;
    }

    /** Lấy cuộc trò chuyện (job, người tìm việc) nếu đã có, chưa có thì tạo. Trả về id. */
    public static function open(int $jobId, int $studentId, int $employerId): int
    {
        Database::run('INSERT IGNORE INTO conversations (job_id, student_id, employer_id) VALUES (?,?,?)', [$jobId, $studentId, $employerId]);
        return (int)Database::value('SELECT id FROM conversations WHERE job_id = ? AND student_id = ?', [$jobId, $studentId]);
    }

    /** Hộp thư: các cuộc trò chuyện của người dùng, mới nhất trước, kèm tin cuối và số tin chưa đọc. */
    public static function inbox(int $userId): array
    {
        return Database::all(
            'SELECT c.*, j.title AS job_title, ep.company_name, us.full_name AS student_name,
                    us.last_seen_at AS student_seen, ue.last_seen_at AS employer_seen,
                    (SELECT m.body FROM messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_body,
                    (SELECT m.sender_id FROM messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_sender,
                    (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.sender_id <> ? AND m.read_at IS NULL) AS unread
             FROM conversations c
             JOIN jobs j ON j.id = c.job_id
             JOIN employer_profiles ep ON ep.user_id = c.employer_id
             JOIN users us ON us.id = c.student_id
             JOIN users ue ON ue.id = c.employer_id
             WHERE c.student_id = ? OR c.employer_id = ?
             ORDER BY c.last_message_at DESC',
            [$userId, $userId, $userId]
        );
    }

    public static function messages(int $convId, int $afterId = 0): array
    {
        return Database::all(
            'SELECT m.id, m.sender_id, m.body, m.created_at, u.full_name AS sender_name
             FROM messages m JOIN users u ON u.id = m.sender_id
             WHERE m.conversation_id = ? AND m.id > ? ORDER BY m.id',
            [$convId, $afterId]
        );
    }

    public static function send(int $convId, int $senderId, string $body): int
    {
        Database::run('INSERT INTO messages (conversation_id, sender_id, body) VALUES (?,?,?)', [$convId, $senderId, $body]);
        $id = Database::insertId();
        Database::run('UPDATE conversations SET last_message_at = NOW() WHERE id = ?', [$convId]);
        return $id;
    }

    /** Đánh dấu đã đọc các tin do phía bên kia gửi. */
    public static function markRead(int $convId, int $userId): void
    {
        Database::run('UPDATE messages SET read_at = NOW() WHERE conversation_id = ? AND sender_id <> ? AND read_at IS NULL', [$convId, $userId]);
    }

    /** Tổng số tin chưa đọc của người dùng (hiện ở huy hiệu trên menu). */
    public static function unreadCount(int $userId): int
    {
        return (int)Database::value(
            'SELECT COUNT(*) FROM messages m JOIN conversations c ON c.id = m.conversation_id
             WHERE (c.student_id = ? OR c.employer_id = ?) AND m.sender_id <> ? AND m.read_at IS NULL',
            [$userId, $userId, $userId]
        );
    }
}
