<?php
class Job
{
    /** Phần SELECT/JOIN dùng lại ở nhiều truy vấn. */
    private const BASE = "SELECT j.*, c.name AS category_name, a.name AS area_name, a.lat AS area_lat, a.lng AS area_lng,
                                 ep.company_name, ep.description AS company_desc, ep.address AS company_address
                          FROM jobs j
                          JOIN categories c ON c.id = j.category_id
                          JOIN areas a ON a.id = j.area_id
                          JOIN employer_profiles ep ON ep.user_id = j.employer_id";

    /** Điều kiện "tin đang hiển thị công khai". */
    private const PUBLIC_COND = "j.status = 'approved' AND (j.deadline IS NULL OR j.deadline >= CURDATE())";

    public static function find(int $id): ?array
    {
        return Database::one(self::BASE . ' WHERE j.id = ?', [$id]);
    }

    /**
     * Tìm kiếm + lọc + phân trang.
     * $f: q, category, area, salary, shift, sort
     * Trả về [danh sách tin, tổng số tin].
     */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where  = [self::PUBLIC_COND];
        $params = [];

        if (($f['q'] ?? '') !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $where[] = '(j.title LIKE ? OR ep.company_name LIKE ? OR j.description LIKE ?
                         OR EXISTS (SELECT 1 FROM job_skills js JOIN skills s ON s.id = js.skill_id
                                    WHERE js.job_id = j.id AND s.name LIKE ?))';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($f['category'])) { $where[] = 'j.category_id = ?'; $params[] = (int)$f['category']; }
        if (!empty($f['area']))     { $where[] = 'j.area_id = ?';     $params[] = (int)$f['area']; }
        if (!empty($f['salary']))   { $where[] = 'j.salary_max >= ?'; $params[] = (int)$f['salary']; }
        // Chọn nhiều ca: tin hiện ra nếu có ÍT NHẤT MỘT trong các ca đã chọn (ví dụ sáng + tối)
        $shifts = array_values(array_intersect(array_keys(SHIFTS), array_map('strval', (array)($f['shift'] ?? []))));
        if ($shifts) {
            $in = implode(',', array_fill(0, count($shifts), '?'));
            $where[] = "EXISTS (SELECT 1 FROM job_schedule sc WHERE sc.job_id = j.id AND sc.shift IN ($in))";
            array_push($params, ...$shifts);
        }

        // Chỉ cho phép các kiểu sắp xếp nằm trong danh sách trắng (không nối chuỗi từ người dùng)
        $order = ['salary' => 'j.salary_max DESC, j.created_at DESC', 'new' => 'j.created_at DESC'][$f['sort'] ?? 'new'] ?? 'j.created_at DESC';

        $whereSql = ' WHERE ' . implode(' AND ', $where);
        $total = (int)Database::value(
            'SELECT COUNT(*) FROM jobs j JOIN employer_profiles ep ON ep.user_id = j.employer_id' . $whereSql, $params
        );

        $limit  = max(1, $perPage);
        $offset = max(0, ($page - 1) * $limit);
        $rows = Database::all(self::BASE . $whereSql . " ORDER BY $order LIMIT $limit OFFSET $offset", $params);

        return [$rows, $total];
    }

    /** Toàn bộ tin đang hiển thị công khai (dùng cho module gợi ý). */
    public static function allLive(): array
    {
        return Database::all(self::BASE . ' WHERE ' . self::PUBLIC_COND . ' ORDER BY j.created_at DESC');
    }

    public static function latest(int $n = 6): array
    {
        $n = max(1, $n);
        return Database::all(self::BASE . ' WHERE ' . self::PUBLIC_COND . " ORDER BY j.created_at DESC LIMIT $n");
    }

    public static function byEmployer(int $employerId): array
    {
        // chèn thêm cột "applicants" (số đơn ứng tuyển) vào ngay sau "SELECT j.*,"
        $sql = str_replace(
            'SELECT j.*,',
            'SELECT j.*, (SELECT COUNT(*) FROM applications ap WHERE ap.job_id = j.id) AS applicants,',
            self::BASE
        );
        return Database::all($sql . ' WHERE j.employer_id = ? ORDER BY j.created_at DESC', [$employerId]);
    }

    public static function byStatus(string $status): array
    {
        $sql = self::BASE;
        $params = [];
        if ($status !== '') {
            $sql .= ' WHERE j.status = ?';
            $params[] = $status;
        }
        return Database::all($sql . ' ORDER BY j.created_at DESC', $params);
    }

    public static function create(int $employerId, array $d): int
    {
        Database::run(
            "INSERT INTO jobs (employer_id, category_id, area_id, title, description, requirements, address,
                               salary_min, salary_max, slots, deadline, status)
             VALUES (?,?,?,?,?,?,?,?,?,?,?, 'pending')",
            [$employerId, $d['category_id'], $d['area_id'], $d['title'], $d['description'], $d['requirements'],
             $d['address'], $d['salary_min'], $d['salary_max'], $d['slots'], $d['deadline'] ?: null]
        );
        return Database::insertId();
    }

    /** Sửa tin xong thì đưa về "chờ duyệt" để admin kiểm tra lại nội dung mới. */
    public static function update(int $id, array $d): void
    {
        Database::run(
            "UPDATE jobs SET category_id=?, area_id=?, title=?, description=?, requirements=?, address=?,
                             salary_min=?, salary_max=?, slots=?, deadline=?, status='pending', reject_reason=NULL
             WHERE id = ?",
            [$d['category_id'], $d['area_id'], $d['title'], $d['description'], $d['requirements'], $d['address'],
             $d['salary_min'], $d['salary_max'], $d['slots'], $d['deadline'] ?: null, $id]
        );
    }

    /** Quản trị viên sửa tin: giữ/đổi trạng thái theo ý admin, không tự đưa về "chờ duyệt". */
    public static function adminUpdate(int $id, array $d, string $status, ?string $reason): void
    {
        Database::run(
            "UPDATE jobs SET category_id=?, area_id=?, title=?, description=?, requirements=?, address=?,
                             salary_min=?, salary_max=?, slots=?, deadline=?, status=?, reject_reason=?
             WHERE id = ?",
            [$d['category_id'], $d['area_id'], $d['title'], $d['description'], $d['requirements'], $d['address'],
             $d['salary_min'], $d['salary_max'], $d['slots'], $d['deadline'] ?: null,
             $status, $status === 'rejected' ? $reason : null, $id]
        );
    }

    public static function setStatus(int $id, string $status, ?string $reason = null): void
    {
        Database::run('UPDATE jobs SET status = ?, reject_reason = ? WHERE id = ?', [$status, $reason, $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM jobs WHERE id = ?', [$id]);   // các bảng liên quan tự xóa nhờ ON DELETE CASCADE
    }

    public static function addView(int $id): void
    {
        Database::run('UPDATE jobs SET views = views + 1 WHERE id = ?', [$id]);
    }

    // ---------- Lưu việc (bookmark) ----------
    public static function isSaved(int $userId, int $jobId): bool
    {
        return (bool)Database::value('SELECT COUNT(*) FROM saved_jobs WHERE user_id = ? AND job_id = ?', [$userId, $jobId]);
    }

    public static function toggleSaved(int $userId, int $jobId): bool
    {
        if (self::isSaved($userId, $jobId)) {
            Database::run('DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?', [$userId, $jobId]);
            return false;
        }
        Database::run('INSERT INTO saved_jobs (user_id, job_id) VALUES (?, ?)', [$userId, $jobId]);
        return true;
    }

    public static function saved(int $userId): array
    {
        return Database::all(
            self::BASE . ' JOIN saved_jobs sj ON sj.job_id = j.id WHERE sj.user_id = ? ORDER BY sj.created_at DESC', [$userId]
        );
    }

    public static function savedIds(int $userId): array
    {
        return array_map('intval', array_column(Database::all('SELECT job_id FROM saved_jobs WHERE user_id = ?', [$userId]), 'job_id'));
    }

    // ---------- Thống kê ----------
    public static function stats(): array
    {
        return [
            'jobs'      => (int)Database::value('SELECT COUNT(*) FROM jobs j WHERE ' . self::PUBLIC_COND),
            'employers' => (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'employer'"),
            'students'  => (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'student'"),
        ];
    }

    public static function adminStats(): array
    {
        return [
            'students'     => (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'student'"),
            'employers'    => (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'employer'"),
            'jobs'         => (int)Database::value('SELECT COUNT(*) FROM jobs'),
            'pending'      => (int)Database::value("SELECT COUNT(*) FROM jobs WHERE status = 'pending'"),
            'applications' => (int)Database::value('SELECT COUNT(*) FROM applications'),
        ];
    }
}
