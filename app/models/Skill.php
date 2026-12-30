<?php

class Skill
{
    /** "Excel,  giao tiếp, excel" -> ['excel', 'giao tiếp'] */
    public static function parse(string $csv): array
    {
        $names = [];
        foreach (preg_split('/[,;\n]+/u', $csv) as $part) {
            $n = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $part)));
            if ($n !== '' && mb_strlen($n) <= 40) {
                $names[$n] = $n;
            }
        }
        return array_slice(array_values($names), 0, 15);
    }

    /** Ghi lại tập kỹ năng của 1 tin ('job') hoặc 1 người tìm việc ('student'). */
    public static function sync(string $type, int $ownerId, array $names): void
    {
        [$table, $col] = $type === 'job' ? ['job_skills', 'job_id'] : ['student_skills', 'user_id'];
        Database::run("DELETE FROM $table WHERE $col = ?", [$ownerId]);
        foreach ($names as $name) {
            Database::run('INSERT IGNORE INTO skills (name) VALUES (?)', [$name]);
            $skillId = (int)Database::value('SELECT id FROM skills WHERE name = ?', [$name]);
            Database::run("INSERT IGNORE INTO $table ($col, skill_id) VALUES (?, ?)", [$ownerId, $skillId]);
        }
    }

    public static function forJob(int $jobId): array
    {
        return array_column(Database::all(
            'SELECT s.name FROM job_skills js JOIN skills s ON s.id = js.skill_id WHERE js.job_id = ? ORDER BY s.name',
            [$jobId]
        ), 'name');
    }

    public static function forStudent(int $userId): array
    {
        return array_column(Database::all(
            'SELECT s.name FROM student_skills ss JOIN skills s ON s.id = ss.skill_id WHERE ss.user_id = ? ORDER BY s.name',
            [$userId]
        ), 'name');
    }

    /** Lấy kỹ năng của nhiều tin một lần (tránh truy vấn lặp) -> [job_id => [tên, ...]] */
    public static function forJobs(array $jobIds): array
    {
        if (!$jobIds) return [];
        $in = implode(',', array_fill(0, count($jobIds), '?'));
        $map = [];
        foreach (Database::all(
            "SELECT js.job_id, s.name FROM job_skills js JOIN skills s ON s.id = js.skill_id WHERE js.job_id IN ($in) ORDER BY s.name",
            array_values($jobIds)
        ) as $r) {
            $map[$r['job_id']][] = $r['name'];
        }
        return $map;
    }

    public static function forStudents(array $userIds): array
    {
        if (!$userIds) return [];
        $in = implode(',', array_fill(0, count($userIds), '?'));
        $map = [];
        foreach (Database::all(
            "SELECT ss.user_id, s.name FROM student_skills ss JOIN skills s ON s.id = ss.skill_id WHERE ss.user_id IN ($in) ORDER BY s.name",
            array_values($userIds)
        ) as $r) {
            $map[$r['user_id']][] = $r['name'];
        }
        return $map;
    }
}
