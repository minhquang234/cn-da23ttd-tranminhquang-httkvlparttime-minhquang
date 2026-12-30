<?php
class User
{
    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::one('SELECT * FROM users WHERE email = ?', [$email]);
    }

    /** Tạo tài khoản + hồ sơ rỗng tương ứng với vai trò. Trả về id mới. */
    public static function create(array $d): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            Database::run(
                'INSERT INTO users (email, password_hash, full_name, phone, role) VALUES (?,?,?,?,?)',
                [$d['email'], password_hash($d['password'], PASSWORD_DEFAULT), $d['full_name'], $d['phone'], $d['role']]
            );
            $id = Database::insertId();
            if ($d['role'] === 'employer') {
                Database::run('INSERT INTO employer_profiles (user_id, company_name) VALUES (?,?)', [$id, $d['company_name']]);
            } else {
                Database::run('INSERT INTO student_profiles (user_id) VALUES (?)', [$id]);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function all(string $role = ''): array
    {
        $sql = 'SELECT u.*, ep.company_name FROM users u LEFT JOIN employer_profiles ep ON ep.user_id = u.id';
        $params = [];
        if ($role !== '') {
            $sql .= ' WHERE u.role = ?';
            $params[] = $role;
        }
        return Database::all($sql . ' ORDER BY u.created_at DESC', $params);
    }

    /** Quản trị viên sửa thông tin người dùng. $newPassword rỗng = giữ mật khẩu cũ. */
    public static function adminUpdate(int $id, array $d, string $newPassword = ''): void
    {
        Database::run('UPDATE users SET email = ?, full_name = ?, phone = ?, status = ? WHERE id = ?',
            [$d['email'], $d['full_name'], $d['phone'] ?: null, $d['status'], $id]);
        if ($newPassword !== '') self::updatePassword($id, $newPassword);
    }

    public static function emailTaken(string $email, int $exceptId): bool
    {
        return (bool)Database::value('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?', [$email, $exceptId]);
    }

    /** Xóa người dùng (không xóa được quản trị viên); các dữ liệu liên quan tự xóa nhờ ON DELETE CASCADE. */
    public static function delete(int $id): void
    {
        Database::run("DELETE FROM users WHERE id = ? AND role <> 'admin'", [$id]);
    }

    public static function toggleStatus(int $id): void
    {
        Database::run("UPDATE users SET status = IF(status = 'active', 'locked', 'active') WHERE id = ? AND role <> 'admin'", [$id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        Database::run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function updateBasic(int $id, string $fullName, string $phone): void
    {
        Database::run('UPDATE users SET full_name = ?, phone = ? WHERE id = ?', [$fullName, $phone, $id]);
    }
}
