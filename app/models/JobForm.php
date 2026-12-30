<?php
/** Đọc và kiểm tra form tin tuyển dụng từ $_POST. Dùng chung cho nhà tuyển dụng và quản trị viên. */
class JobForm
{
    /** Đọc + kiểm tra dữ liệu form tin tuyển dụng. Trả về [data, errors, slots, skills]. */
    public static function collect(): array
    {
        $d = [
            'title'        => self::str('title'),
            'category_id'  => self::int('category_id'),
            'area_id'      => self::int('area_id'),
            'address'      => self::str('address'),
            'salary_min'   => self::int('salary_min'),
            'salary_max'   => self::int('salary_max'),
            'slots'        => self::int('slots'),
            'deadline'     => self::str('deadline'),
            'description'  => self::str('description'),
            'requirements' => self::str('requirements'),
        ];
        $slots  = Schedule::parse($_POST['schedule'] ?? []);
        $skills = Skill::parse(self::str('skills'));

        $e = [];
        if (mb_strlen($d['title']) < 5 || mb_strlen($d['title']) > 150) $e[] = 'Tiêu đề phải từ 5 đến 150 ký tự.';
        if (!Database::value('SELECT COUNT(*) FROM categories WHERE id = ?', [$d['category_id']])) $e[] = 'Vui lòng chọn ngành nghề.';
        if (!Database::value('SELECT COUNT(*) FROM areas WHERE id = ?', [$d['area_id']])) $e[] = 'Vui lòng chọn khu vực.';
        if ($d['salary_min'] < 1000 || $d['salary_max'] > 1000000) $e[] = 'Mức lương theo giờ phải nằm trong khoảng 1.000đ – 1.000.000đ.';
        elseif ($d['salary_min'] > $d['salary_max']) $e[] = 'Lương tối thiểu không được lớn hơn lương tối đa.';
        if ($d['slots'] < 1 || $d['slots'] > 999) $e[] = 'Số lượng tuyển phải từ 1 đến 999.';
        if ($d['deadline'] !== '') {
            $dt = DateTime::createFromFormat('Y-m-d', $d['deadline']);
            if (!$dt || $dt->format('Y-m-d') !== $d['deadline']) $e[] = 'Hạn nộp hồ sơ không hợp lệ.';
            elseif ($d['deadline'] < date('Y-m-d')) $e[] = 'Hạn nộp hồ sơ phải từ hôm nay trở đi.';
        }
        if (mb_strlen($d['description']) < 20) $e[] = 'Mô tả công việc cần ít nhất 20 ký tự.';
        if (!$slots) $e[] = 'Hãy chọn ít nhất một ca làm việc trong bảng lịch.';

        $d['skills'] = self::str('skills');
        return [$d, $e, $slots, $skills];
    }

    private static function str(string $key): string
    {
        $v = $_POST[$key] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    private static function int(string $key): int
    {
        return (int)self::str($key);
    }
}
