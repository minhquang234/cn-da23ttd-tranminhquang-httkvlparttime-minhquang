<?php
class Schedule
{
    /** Form gửi lên dạng schedule[] = "2-sang" -> [[2,'sang'], ...] */
    public static function parse($input): array
    {
        $out = [];
        foreach ((array)$input as $v) {
            if (is_string($v) && preg_match('/^([1-7])-(sang|chieu|toi)$/', $v, $m)) {
                $out[$v] = [(int)$m[1], $m[2]];
            }
        }
        return array_values($out);
    }

    private static function target(string $type): array
    {
        return $type === 'job' ? ['job_schedule', 'job_id'] : ['student_availability', 'user_id'];
    }

    public static function sync(string $type, int $ownerId, array $slots): void
    {
        [$table, $col] = self::target($type);
        Database::run("DELETE FROM $table WHERE $col = ?", [$ownerId]);
        foreach ($slots as [$day, $shift]) {
            Database::run("INSERT INTO $table ($col, day_of_week, shift) VALUES (?,?,?)", [$ownerId, $day, $shift]);
        }
    }

    /** Trả về mảng khóa "2-sang" để view biết ô nào được tick. */
    public static function keys(string $type, int $ownerId): array
    {
        [$table, $col] = self::target($type);
        $keys = [];
        foreach (Database::all("SELECT day_of_week, shift FROM $table WHERE $col = ?", [$ownerId]) as $r) {
            $keys[] = $r['day_of_week'] . '-' . $r['shift'];
        }
        return $keys;
    }

    /** Danh sách ca khác nhau của một tin, ví dụ ['sang','toi'] */
    public static function shiftsOfJob(int $jobId): array
    {
        return array_column(Database::all('SELECT DISTINCT shift FROM job_schedule WHERE job_id = ?', [$jobId]), 'shift');
    }

    /** Lịch của nhiều tin cùng lúc -> [job_id => ["2-sang", "3-toi", ...]] */
    public static function keysOfJobs(array $jobIds): array
    {
        if (!$jobIds) return [];
        $in = implode(',', array_fill(0, count($jobIds), '?'));
        $map = [];
        foreach (Database::all("SELECT job_id, day_of_week, shift FROM job_schedule WHERE job_id IN ($in)", array_values($jobIds)) as $r) {
            $map[$r['job_id']][] = $r['day_of_week'] . '-' . $r['shift'];
        }
        return $map;
    }

    public static function shiftsOfJobs(array $jobIds): array
    {
        if (!$jobIds) return [];
        $in = implode(',', array_fill(0, count($jobIds), '?'));
        $map = [];
        foreach (Database::all("SELECT DISTINCT job_id, shift FROM job_schedule WHERE job_id IN ($in)", array_values($jobIds)) as $r) {
            $map[$r['job_id']][] = $r['shift'];
        }
        return $map;
    }
}
