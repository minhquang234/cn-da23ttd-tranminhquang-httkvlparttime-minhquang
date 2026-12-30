<?php
/** Hồ sơ người tìm việc (student_profiles) và hồ sơ nhà tuyển dụng (employer_profiles). */
class Profile
{
    public static function student(int $userId): array
    {
        return Database::one('SELECT * FROM student_profiles WHERE user_id = ?', [$userId]) ?? [
            'user_id' => $userId, 'school' => '', 'major' => '', 'bio' => '', 'area_id' => null, 'expected_salary' => null,
        ];
    }

    public static function saveStudent(int $userId, array $d): void
    {
        Database::run(
            'INSERT INTO student_profiles (user_id, school, major, bio, area_id, expected_salary) VALUES (?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE school = VALUES(school), major = VALUES(major), bio = VALUES(bio),
                                     area_id = VALUES(area_id), expected_salary = VALUES(expected_salary)',
            [$userId, $d['school'], $d['major'], $d['bio'], $d['area_id'] ?: null, $d['expected_salary'] ?: null]
        );
    }

    public static function employer(int $userId): array
    {
        return Database::one('SELECT * FROM employer_profiles WHERE user_id = ?', [$userId]) ?? [
            'user_id' => $userId, 'company_name' => '', 'address' => '', 'area_id' => null, 'description' => '', 'website' => '',
        ];
    }

    public static function setCompanyName(int $userId, string $name): void
    {
        Database::run('UPDATE employer_profiles SET company_name = ? WHERE user_id = ?', [$name, $userId]);
    }

    public static function saveEmployer(int $userId, array $d): void
    {
        Database::run(
            'UPDATE employer_profiles SET company_name = ?, address = ?, area_id = ?, description = ?, website = ? WHERE user_id = ?',
            [$d['company_name'], $d['address'], $d['area_id'] ?: null, $d['description'], $d['website'], $userId]
        );
    }
}
