<?php
class Application
{
    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT ap.*, j.employer_id, j.title FROM applications ap JOIN jobs j ON j.id = ap.job_id WHERE ap.id = ?', [$id]
        );
    }

    /** Mã các tin mà người tìm việc đã ứng tuyển. */
    public static function jobIdsOfStudent(int $studentId): array
    {
        return array_map('intval', array_column(
            Database::all('SELECT job_id FROM applications WHERE student_id = ?', [$studentId]), 'job_id'));
    }

    public static function exists(int $jobId, int $studentId): bool
    {
        return (bool)Database::value('SELECT COUNT(*) FROM applications WHERE job_id = ? AND student_id = ?', [$jobId, $studentId]);
    }

    public static function create(int $jobId, int $studentId, string $message): void
    {
        Database::run('INSERT INTO applications (job_id, student_id, message) VALUES (?,?,?)', [$jobId, $studentId, $message]);
    }

    public static function forStudent(int $studentId): array
    {
        return Database::all(
            'SELECT ap.*, j.title, j.salary_min, j.salary_max, j.status AS job_status, ep.company_name, a.name AS area_name
             FROM applications ap
             JOIN jobs j ON j.id = ap.job_id
             JOIN employer_profiles ep ON ep.user_id = j.employer_id
             JOIN areas a ON a.id = j.area_id
             WHERE ap.student_id = ? ORDER BY ap.created_at DESC', [$studentId]
        );
    }

    public static function forJob(int $jobId): array
    {
        return Database::all(
            'SELECT ap.*, u.full_name, u.email, u.phone, sp.school, sp.major, sp.bio, sp.expected_salary, a.name AS area_name
             FROM applications ap
             JOIN users u ON u.id = ap.student_id
             LEFT JOIN student_profiles sp ON sp.user_id = u.id
             LEFT JOIN areas a ON a.id = sp.area_id
             WHERE ap.job_id = ? ORDER BY ap.created_at DESC', [$jobId]
        );
    }

    public static function setStatus(int $id, string $status): void
    {
        Database::run('UPDATE applications SET status = ? WHERE id = ?', [$status, $id]);
    }

    /** Người tìm việc chỉ được rút đơn khi đơn còn "chờ duyệt". */
    public static function withdraw(int $id, int $studentId): bool
    {
        return Database::run("DELETE FROM applications WHERE id = ? AND student_id = ? AND status = 'pending'", [$id, $studentId])->rowCount() > 0;
    }
}
