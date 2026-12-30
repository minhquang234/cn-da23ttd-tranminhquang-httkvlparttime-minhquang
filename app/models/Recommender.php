<?php

class Recommender
{
    public const WEIGHTS = ['skills' => 0.40, 'schedule' => 0.25, 'distance' => 0.20, 'salary' => 0.15];
    public const MAX_KM = 60;
    public const SALARY_TOLERANCE = 0.8;

    /** Gom dữ liệu hồ sơ của người tìm việc cần cho việc chấm điểm. */
    public static function context(int $userId): array
    {
        $p = Profile::student($userId);
        $area = $p['area_id'] ? Database::one('SELECT id, name, lat, lng FROM areas WHERE id = ?', [$p['area_id']]) : null;
        return [
            'skills'   => Skill::forStudent($userId),
            'slots'    => Schedule::keys('student', $userId),
            'area'     => $area,
            'expected' => (int)$p['expected_salary'],
        ];
    }

    /** Hồ sơ có ít nhất một thông tin để gợi ý chưa? */
    public static function hasData(array $ctx): bool
    {
        return $ctx['skills'] || $ctx['slots'] || $ctx['area'] || $ctx['expected'] > 0;
    }

    /** Khoảng cách giữa 2 tọa độ trên mặt cầu (km) – công thức Haversine. */
    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return 2 * $r * asin(min(1, sqrt($a)));
    }

    public static function jaccard(array $a, array $b): float
    {
        $union = count(array_unique(array_merge($a, $b)));
        return $union === 0 ? 0.0 : count(array_intersect($a, $b)) / $union;
    }

    
    public static function score(array $ctx, array $job, array $jobSkills, array $jobSlots): ?array
    {
        $parts = [];
        $why   = [];

        // --- Kỹ năng (Jaccard)
        if ($ctx['skills'] && $jobSkills) {
            $parts['skills'] = self::jaccard($ctx['skills'], $jobSkills);
            $common = array_values(array_intersect($ctx['skills'], $jobSkills));
            if ($common) $why[] = 'Khớp kỹ năng: ' . implode(', ', $common);
        }

        // --- Lịch (hệ số trùng); không trùng ca nào thì loại
        if ($ctx['slots'] && $jobSlots) {
            $overlap = count(array_intersect($ctx['slots'], $jobSlots));
            if ($overlap === 0) return null;
            $parts['schedule'] = $overlap / min(count($ctx['slots']), count($jobSlots));
            $why[] = "Trùng $overlap/" . count($jobSlots) . ' ca làm của tin';
        }

        // --- Khoảng cách (Haversine); quá xa thì loại
        if ($ctx['area'] && isset($job['area_lat'])) {
            $km = self::haversine((float)$ctx['area']['lat'], (float)$ctx['area']['lng'], (float)$job['area_lat'], (float)$job['area_lng']);
            if ($km > self::MAX_KM) return null;
            $parts['distance'] = max(0.0, 1 - $km / self::MAX_KM);
            $why[] = $km < 1 ? 'Cùng khu vực với bạn' : 'Cách bạn khoảng ' . round($km) . ' km';
        }

        // --- Lương mong muốn; thấp hơn ngưỡng thì loại
        if ($ctx['expected'] > 0) {
            if ($job['salary_max'] < $ctx['expected'] * self::SALARY_TOLERANCE) return null;
            $parts['salary'] = min(1.0, $job['salary_max'] / $ctx['expected']);
            $why[] = $job['salary_max'] >= $ctx['expected'] ? 'Đạt mức lương mong muốn' : 'Gần mức lương mong muốn';
        }

        if (!$parts) return null;

        $sum = 0.0;
        $wsum = 0.0;
        foreach ($parts as $k => $v) {
            $sum  += self::WEIGHTS[$k] * $v;
            $wsum += self::WEIGHTS[$k];
        }
        return ['score' => (int)round($sum / $wsum * 100), 'why' => $why, 'parts' => $parts];
    }

    /**
     * Danh sách gợi ý cho 1 người tìm việc, xếp giảm dần theo điểm.
     * Mỗi phần tử là dòng của tin + khóa 'match' (kết quả score()).
     */
    public static function recommend(int $userId, int $limit = 0): array
    {
        $ctx = self::context($userId);
        if (!self::hasData($ctx)) return [];

        $jobs    = Job::allLive();
        $ids     = array_column($jobs, 'id');
        $skills  = Skill::forJobs($ids);
        $slots   = Schedule::keysOfJobs($ids);
        $applied = Application::jobIdsOfStudent($userId);

        $out = [];
        foreach ($jobs as $job) {
            $id = (int)$job['id'];
            if (in_array($id, $applied, true)) continue;
            $m = self::score($ctx, $job, $skills[$id] ?? [], $slots[$id] ?? []);
            if ($m) {
                $job['match'] = $m;
                $out[] = $job;
            }
        }
        // điểm cao trước; bằng điểm thì tin mới hơn trước
        usort($out, fn($a, $b) => [$b['match']['score'], $b['created_at']] <=> [$a['match']['score'], $a['created_at']]);
        return $limit > 0 ? array_slice($out, 0, $limit) : $out;
    }

    /** Điểm phù hợp của 1 tin cụ thể (hiện ở trang chi tiết). null nếu hồ sơ chưa đủ dữ liệu hoặc tin bị loại. */
    public static function forJob(int $userId, array $job): ?array
    {
        $ctx = self::context($userId);
        if (!self::hasData($ctx)) return null;
        $id = (int)$job['id'];
        return self::score($ctx, $job, Skill::forJob($id), Schedule::keysOfJobs([$id])[$id] ?? []);
    }
}
