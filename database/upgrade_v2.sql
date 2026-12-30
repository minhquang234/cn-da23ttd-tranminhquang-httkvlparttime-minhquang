-- =====================================================================
--  NÂNG CẤP v2: chỉ THÊM 2 bảng nhắn tin, KHÔNG xóa dữ liệu hiện có.
--  Dùng khi bạn đã import CSDL bản đầu và có dữ liệu riêng.
--  phpMyAdmin -> chọn CSDL parttime_db -> tab Import -> chọn file này.
-- =====================================================================
SET NAMES utf8mb4;
USE parttime_db;

-- ---------- Nhắn tin giữa sinh viên và nhà tuyển dụng ----------
-- Mỗi cuộc trò chuyện gắn với 1 tin tuyển dụng + 1 sinh viên (không trùng lặp).
CREATE TABLE IF NOT EXISTS conversations (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_id          INT UNSIGNED NOT NULL,
  student_id      INT UNSIGNED NOT NULL,
  employer_id     INT UNSIGNED NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_message_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_conv (job_id, student_id),
  INDEX idx_student  (student_id, last_message_at),
  INDEX idx_employer (employer_id, last_message_at),
  FOREIGN KEY (job_id)      REFERENCES jobs(id)  ON DELETE CASCADE,
  FOREIGN KEY (student_id)  REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  conversation_id INT UNSIGNED NOT NULL,
  sender_id       INT UNSIGNED NOT NULL,
  body            VARCHAR(1000) NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at         DATETIME NULL COMMENT 'NULL = người nhận chưa đọc',
  INDEX idx_conv (conversation_id, id),
  FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id)       REFERENCES users(id)         ON DELETE CASCADE
) ENGINE=InnoDB;
