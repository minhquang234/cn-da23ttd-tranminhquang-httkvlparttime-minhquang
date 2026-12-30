-- =====================================================================
--  NÂNG CẤP v3: thêm cột "lần hoạt động gần nhất" cho trạng thái online.
--  KHÔNG BẮT BUỘC chạy: web tự thêm cột này ở lần đăng nhập đầu tiên.
--  Nếu muốn chạy tay: phpMyAdmin -> chọn CSDL parttime_db -> tab SQL -> dán lệnh dưới.
-- =====================================================================
USE parttime_db;
ALTER TABLE users ADD COLUMN last_seen_at DATETIME NULL;
