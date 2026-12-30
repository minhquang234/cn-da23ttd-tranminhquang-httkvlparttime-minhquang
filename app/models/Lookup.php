<?php
/** Danh mục dùng chung: ngành nghề (categories) và khu vực (areas). */
class Lookup
{
    public static function categories(): array
    {
        return Database::all('SELECT * FROM categories ORDER BY name');
    }

    public static function categoriesWithCount(): array
    {
        return Database::all(
            "SELECT c.*, (SELECT COUNT(*) FROM jobs j WHERE j.category_id = c.id AND j.status = 'approved'
                          AND (j.deadline IS NULL OR j.deadline >= CURDATE())) AS job_count
             FROM categories c ORDER BY c.name"
        );
    }

    public static function areas(): array
    {
        return Database::all('SELECT * FROM areas ORDER BY id');
    }

    public static function addCategory(string $name): bool
    {
        if (Database::value('SELECT COUNT(*) FROM categories WHERE name = ?', [$name])) {
            return false;
        }
        Database::run('INSERT INTO categories (name) VALUES (?)', [$name]);
        return true;
    }

    /** Đổi tên ngành nghề. Trả về false nếu trùng tên ngành khác. */
    public static function renameCategory(int $id, string $name): bool
    {
        if (Database::value('SELECT COUNT(*) FROM categories WHERE name = ? AND id <> ?', [$name, $id])) return false;
        Database::run('UPDATE categories SET name = ? WHERE id = ?', [$name, $id]);
        return true;
    }

    /** Chỉ xóa được khi chưa có tin nào thuộc ngành này. */
    public static function deleteCategory(int $id): bool
    {
        if (Database::value('SELECT COUNT(*) FROM jobs WHERE category_id = ?', [$id])) {
            return false;
        }
        Database::run('DELETE FROM categories WHERE id = ?', [$id]);
        return true;
    }
}
