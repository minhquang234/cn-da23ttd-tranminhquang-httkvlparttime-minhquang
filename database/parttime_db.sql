-- =====================================================================
--  CSDL: PartTime Trà Vinh  (MySQL / MariaDB, utf8mb4)
--  Cách dùng: phpMyAdmin -> tab "Import" -> chọn file này -> Thực hiện.
--  File gồm 2 phần: (1) tạo cấu trúc bảng, (2) dữ liệu mẫu để demo.
-- =====================================================================
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS parttime_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE parttime_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS messages, conversations, saved_jobs, applications, student_availability, job_schedule,
                     student_skills, job_skills, skills, jobs, student_profiles,
                     employer_profiles, categories, areas, users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- (1) CẤU TRÚC BẢNG ----------

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(100) NOT NULL,
  phone         VARCHAR(20)  NULL,
  role          ENUM('student','employer','admin') NOT NULL DEFAULT 'student',
  status        ENUM('active','locked') NOT NULL DEFAULT 'active',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_seen_at  DATETIME NULL            -- lần hoạt động gần nhất (trạng thái online)
) ENGINE=InnoDB;

-- Khu vực kèm tọa độ (lat/lng) để sau này tính khoảng cách cho module gợi ý
CREATE TABLE areas (
  id   TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  lat  DECIMAL(9,6) NOT NULL,
  lng  DECIMAL(9,6) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
  id   TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE student_profiles (
  user_id         INT UNSIGNED PRIMARY KEY,
  school          VARCHAR(120) NULL,
  major           VARCHAR(120) NULL,
  bio             TEXT NULL,
  area_id         TINYINT UNSIGNED NULL,
  expected_salary INT UNSIGNED NULL COMMENT 'Mức lương mong muốn (VNĐ/giờ)',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE employer_profiles (
  user_id      INT UNSIGNED PRIMARY KEY,
  company_name VARCHAR(150) NOT NULL,
  address      VARCHAR(255) NULL,
  area_id      TINYINT UNSIGNED NULL,
  description  TEXT NULL,
  website      VARCHAR(200) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE jobs (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id   INT UNSIGNED NOT NULL,
  category_id   TINYINT UNSIGNED NOT NULL,
  area_id       TINYINT UNSIGNED NOT NULL,
  title         VARCHAR(150) NOT NULL,
  description   TEXT NOT NULL,
  requirements  TEXT NULL,
  address       VARCHAR(255) NULL,
  salary_min    INT UNSIGNED NOT NULL COMMENT 'VNĐ/giờ',
  salary_max    INT UNSIGNED NOT NULL COMMENT 'VNĐ/giờ',
  slots         SMALLINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Số người cần tuyển',
  deadline      DATE NULL,
  status        ENUM('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
  reject_reason VARCHAR(255) NULL,
  views         INT UNSIGNED NOT NULL DEFAULT 0,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (area_id)     REFERENCES areas(id),
  INDEX idx_status_created (status, created_at),
  INDEX idx_filter (category_id, area_id, salary_max)
) ENGINE=InnoDB;

-- Kỹ năng dạng thẻ + 2 bảng nối (quan hệ nhiều-nhiều)
CREATE TABLE skills (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE job_skills (
  job_id   INT UNSIGNED NOT NULL,
  skill_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (job_id, skill_id),
  FOREIGN KEY (job_id)   REFERENCES jobs(id)   ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE student_skills (
  user_id  INT UNSIGNED NOT NULL,
  skill_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, skill_id),
  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Lịch: day_of_week 1..7 = Thứ 2..CN ; shift = ca sáng/chiều/tối
CREATE TABLE job_schedule (
  job_id      INT UNSIGNED NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL,
  shift       ENUM('sang','chieu','toi') NOT NULL,
  PRIMARY KEY (job_id, day_of_week, shift),
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE student_availability (
  user_id     INT UNSIGNED NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL,
  shift       ENUM('sang','chieu','toi') NOT NULL,
  PRIMARY KEY (user_id, day_of_week, shift),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE applications (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_id     INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  message    VARCHAR(1000) NULL,
  status     ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_job_student (job_id, student_id),      -- mỗi sinh viên chỉ ứng tuyển 1 lần / tin
  FOREIGN KEY (job_id)     REFERENCES jobs(id)  ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE saved_jobs (
  user_id    INT UNSIGNED NOT NULL,
  job_id     INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, job_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id)  REFERENCES jobs(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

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

-- ---------- (2) DỮ LIỆU MẪU ----------
-- Tất cả tài khoản demo có mật khẩu: 123456

INSERT INTO areas (id,name,lat,lng) VALUES
(1,'TP. Trà Vinh',9.9347,106.3345),
(2,'Càng Long',9.9806,106.2033),
(3,'Châu Thành (Trà Vinh)',9.8867,106.4047),
(4,'Cầu Ngang',9.806,106.445),
(5,'TP. Vĩnh Long',10.2537,105.9722),
(6,'Long Hồ',10.195,105.965),
(7,'Vũng Liêm',10.0586,106.1856),
(8,'Bình Minh',10.0333,105.8333);

INSERT INTO categories (id,name) VALUES
(1,'Phục vụ – Quán ăn'),
(2,'Bán hàng – Thu ngân'),
(3,'Gia sư – Dạy kèm'),
(4,'Marketing – Content'),
(5,'Công nghệ thông tin'),
(6,'Giao hàng – Vận chuyển'),
(7,'Nhập liệu – Văn phòng'),
(8,'Sự kiện – PG/MC');

INSERT INTO users (id,email,password_hash,full_name,phone,role) VALUES
(1,'admin@parttime.local','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Quản trị viên','0900000000','admin'),
(2,'quancafe@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Nguyễn Thị Lan','0911111111','employer'),
(3,'tienloi@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Trần Văn Hậu','0922222222','employer'),
(4,'anhngu@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Lê Minh Thư','0933333333','employer'),
(5,'congtyso@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Phạm Quốc Bảo','0944444444','employer'),
(6,'nhahang@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Võ Thị Hồng','0955555555','employer'),
(7,'sv1@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Nguyễn Văn An','0966666666','student'),
(8,'sv2@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Trần Thị Bích','0977777777','student'),
(9,'sv3@demo.vn','$2y$10$1AQdj1ufUa01z.gC2S6djufE/5kKBA1BIq6kzyXDq8xPv5F/OzvSq','Lê Hoàng Phúc','0988888888','student');

INSERT INTO employer_profiles (user_id,company_name,address,area_id,description) VALUES
(2,'Cà phê Nắng Xanh','12 Nguyễn Thị Minh Khai, Phường 1',1,'Quán cà phê sân vườn gần Đại học Trà Vinh, ưu tiên nhân viên là sinh viên, giờ giấc linh hoạt theo lịch học.'),
(3,'Cửa hàng tiện lợi Gió Mới','85 Phan Văn Đáng, TP. Vĩnh Long',5,'Chuỗi cửa hàng tiện lợi mở cửa sớm đến khuya, cần nhân viên bán hàng theo ca.'),
(4,'Trung tâm Anh ngữ Mekong Star','5 Lê Lợi, Phường 2, TP. Trà Vinh',1,'Trung tâm dạy tiếng Anh thiếu nhi và luyện thi chứng chỉ, tuyển trợ giảng và gia sư là sinh viên.'),
(5,'Công ty Giải pháp số Cửu Long','30 Hoàng Thái Hiếu, TP. Vĩnh Long',5,'Công ty phần mềm và truyền thông số cho doanh nghiệp nhỏ trong khu vực.'),
(6,'Nhà hàng Hương Đồng','Quốc lộ 53, Long Đức, TP. Trà Vinh',1,'Nhà hàng tiệc cưới và ẩm thực địa phương, thường xuyên cần nhân viên thời vụ cuối tuần.');

INSERT INTO student_profiles (user_id,school,major,bio,area_id,expected_salary) VALUES
(7,'Đại học Trà Vinh','Công nghệ thông tin','Sinh viên năm 3, thích làm việc nhóm, có thể làm ca tối và cuối tuần.',1,25000),
(8,'Đại học Trà Vinh','Ngôn ngữ Anh','Có kinh nghiệm dạy kèm tiếng Anh cho học sinh cấp 2.',1,30000),
(9,'Đại học Cửu Long','Quản trị kinh doanh','Năng động, giao tiếp tốt, mong muốn làm việc gần nhà tại Vĩnh Long.',5,22000);

INSERT INTO jobs (id,employer_id,category_id,area_id,title,description,requirements,address,salary_min,salary_max,slots,deadline,status,reject_reason,created_at) VALUES
(1,2,1,1,'Nhân viên phục vụ quán cà phê','Đón khách, nhận order, bưng bê đồ uống và giữ gìn vệ sinh khu vực làm việc. Được hỗ trợ ăn nhẹ trong ca, nghỉ giữa ca 15 phút.','Nhanh nhẹn, thân thiện, ưu tiên sinh viên ở gần trường. Không yêu cầu kinh nghiệm, được hướng dẫn từ đầu.','12 Nguyễn Thị Minh Khai, P.1',20000,25000,3,DATE_ADD(CURDATE(), INTERVAL 30 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 5 HOUR)),
(2,2,1,1,'Pha chế (barista) bán thời gian','Pha chế các loại cà phê, trà, sinh tố theo công thức của quán, kiểm kê nguyên liệu cuối ca.','Có kinh nghiệm pha chế là lợi thế, chịu khó học hỏi. Làm tối thiểu 3 buổi/tuần.','12 Nguyễn Thị Minh Khai, P.1',25000,32000,1,DATE_ADD(CURDATE(), INTERVAL 25 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 20 HOUR)),
(3,3,2,5,'Nhân viên bán hàng ca tối','Bán hàng, sắp xếp hàng hóa lên kệ, thu ngân và giữ vệ sinh cửa hàng trong ca tối (17h – 22h).','Trung thực, cẩn thận, tính toán nhanh. Ưu tiên bạn có thể làm ổn định từ 4 buổi/tuần.','85 Phan Văn Đáng, TP. Vĩnh Long',22000,24000,4,DATE_ADD(CURDATE(), INTERVAL 20 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 8 HOUR)),
(4,3,2,5,'Thu ngân cuối tuần','Thanh toán cho khách, đối soát doanh thu cuối ca bằng phần mềm bán hàng.','Biết dùng máy tính cơ bản, cẩn thận với tiền mặt.','85 Phan Văn Đáng, TP. Vĩnh Long',23000,26000,2,DATE_ADD(CURDATE(), INTERVAL 40 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 30 HOUR)),
(5,4,3,1,'Trợ giảng tiếng Anh thiếu nhi','Hỗ trợ giáo viên chính trong lớp, chấm bài, tổ chức trò chơi và nhắc bài cho học sinh tiểu học.','Sinh viên ngành Ngôn ngữ Anh hoặc có IELTS 5.5+, yêu trẻ, kiên nhẫn.','5 Lê Lợi, P.2, TP. Trà Vinh',40000,60000,2,DATE_ADD(CURDATE(), INTERVAL 35 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(6,4,3,1,'Gia sư Toán lớp 8 – 9','Dạy kèm Toán 1 kèm 1 hoặc nhóm nhỏ, theo giáo trình lớp 8 – 9, báo cáo tiến độ cho phụ huynh mỗi tháng.','Sinh viên năm 2 trở lên, nắm vững kiến thức Toán THCS, có phương tiện đi lại.','Dạy tại nhà học sinh, TP. Trà Vinh',50000,70000,3,DATE_ADD(CURDATE(), INTERVAL 45 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 50 HOUR)),
(7,5,5,5,'Lập trình viên web thực tập (PHP)','Tham gia xây dựng website cho khách hàng nhỏ: sửa lỗi, viết chức năng theo yêu cầu, làm việc cùng mentor.','Biết PHP và MySQL cơ bản, hiểu HTML/CSS. Có sản phẩm cá nhân hoặc đồ án là điểm cộng.','30 Hoàng Thái Hiếu, TP. Vĩnh Long',30000,40000,2,DATE_ADD(CURDATE(), INTERVAL 50 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 12 HOUR)),
(8,5,4,5,'Content creator mạng xã hội','Lên ý tưởng và viết bài cho fanpage, thiết kế ảnh bằng Canva, theo dõi tương tác bài đăng.','Viết tốt tiếng Việt, có gu thẩm mỹ, biết Canva hoặc Photoshop.','30 Hoàng Thái Hiếu, TP. Vĩnh Long',25000,35000,1,DATE_ADD(CURDATE(), INTERVAL 28 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 26 HOUR)),
(9,5,7,5,'Nhập liệu và hỗ trợ văn phòng','Nhập dữ liệu hóa đơn vào Excel, scan và lưu trữ hồ sơ, hỗ trợ các việc văn phòng khác.','Gõ máy nhanh, dùng Excel cơ bản, cẩn thận và trung thực.','30 Hoàng Thái Hiếu, TP. Vĩnh Long',20000,22000,2,DATE_ADD(CURDATE(), INTERVAL 15 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 70 HOUR)),
(10,6,1,1,'Phục vụ tiệc cưới cuối tuần','Bưng bê, dọn bàn, hỗ trợ bếp trong các buổi tiệc cưới. Có cơm trong ca, thù lao trả ngay cuối buổi.','Sức khỏe tốt, đúng giờ, ngoại hình gọn gàng. Có thể làm cả thứ 7 và Chủ nhật.','Quốc lộ 53, Long Đức, TP. Trà Vinh',22500,25000,10,DATE_ADD(CURDATE(), INTERVAL 12 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 36 HOUR)),
(11,6,8,1,'PG sự kiện giới thiệu sản phẩm','Giới thiệu sản phẩm, phát tờ rơi và hỗ trợ khách tại các gian hàng sự kiện cuối tuần.','Ngoại hình ưa nhìn, giọng nói rõ, hoạt bát, không ngại tiếp xúc người lạ.','Các điểm sự kiện tại Trà Vinh',30000,40000,6,DATE_ADD(CURDATE(), INTERVAL 18 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 44 HOUR)),
(12,3,6,5,'Giao hàng nội thành (xe máy)','Giao hàng cho khách trong nội thành Vĩnh Long, thu hộ tiền (COD) và nộp lại cuối ca.','Có xe máy, bằng lái A1, thuộc đường. Phụ cấp xăng xe riêng.','Cửa hàng Gió Mới, TP. Vĩnh Long',25000,35000,3,DATE_ADD(CURDATE(), INTERVAL 22 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 60 HOUR)),
(13,2,2,2,'Nhân viên bán hàng quán nước Càng Long','Bán nước, thu tiền và dọn dẹp quầy. Làm theo ca xoay, linh hoạt với lịch thi của sinh viên.','Ưu tiên người ở Càng Long hoặc gần đó.','Thị trấn Càng Long',18000,22000,2,DATE_ADD(CURDATE(), INTERVAL 26 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 90 HOUR)),
(14,4,3,5,'Gia sư Tin học văn phòng','Dạy Word, Excel, PowerPoint cho học sinh và người đi làm theo giáo trình có sẵn.','Sinh viên CNTT hoặc Kinh tế, sử dụng thành thạo Office, giao tiếp tốt.','Dạy online/tại nhà, TP. Vĩnh Long',45000,60000,2,DATE_ADD(CURDATE(), INTERVAL 60 DAY),'approved',NULL,DATE_SUB(NOW(), INTERVAL 120 HOUR)),
(15,5,5,5,'Quản trị fanpage và hỗ trợ khách hàng','Trả lời tin nhắn khách hàng trên fanpage và Zalo, tổng hợp phản hồi gửi quản lý.','Nhanh nhẹn, viết tốt, trực được các buổi tối trong tuần.','30 Hoàng Thái Hiếu, TP. Vĩnh Long',22000,28000,1,DATE_ADD(CURDATE(), INTERVAL 30 DAY),'pending',NULL,DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(16,6,1,1,'Phụ bếp thời vụ','Sơ chế nguyên liệu và hỗ trợ đầu bếp chuẩn bị món cho tiệc.','Chịu khó, sạch sẽ, làm được sáng cuối tuần.','Quốc lộ 53, Long Đức, TP. Trà Vinh',22000,26000,2,DATE_ADD(CURDATE(), INTERVAL 14 DAY),'pending',NULL,DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(17,2,2,1,'Chạy bàn kiêm thu ngân (đăng sai mô tả)','Làm nhiều việc.','Không yêu cầu.','12 Nguyễn Thị Minh Khai, P.1',5000,8000,1,DATE_ADD(CURDATE(), INTERVAL 10 DAY),'rejected','Mô tả công việc quá sơ sài và mức lương dưới mức tối thiểu vùng. Vui lòng bổ sung rõ ràng rồi gửi lại.',DATE_SUB(NOW(), INTERVAL 100 HOUR));

INSERT INTO skills (id,name) VALUES
(1,'giao tiếp'),
(2,'phục vụ'),
(3,'chăm sóc khách hàng'),
(4,'pha chế'),
(5,'bán hàng'),
(6,'thu ngân'),
(7,'excel'),
(8,'tin học văn phòng'),
(9,'tiếng anh'),
(10,'sư phạm'),
(11,'toán'),
(12,'php'),
(13,'mysql'),
(14,'html'),
(15,'css'),
(16,'javascript'),
(17,'viết content'),
(18,'canva'),
(19,'photoshop'),
(20,'nhập liệu'),
(21,'chịu khó'),
(22,'làm việc nhóm'),
(23,'chạy xe máy'),
(24,'giao hàng');

INSERT INTO job_skills (job_id,skill_id) VALUES
(1,1),
(1,2),
(1,3),
(2,4),
(2,1),
(3,5),
(3,6),
(3,1),
(4,6),
(4,7),
(4,8),
(5,9),
(5,1),
(5,10),
(6,11),
(6,10),
(6,1),
(7,12),
(7,13),
(7,14),
(7,15),
(7,16),
(8,17),
(8,18),
(8,19),
(9,7),
(9,20),
(9,8),
(10,2),
(10,21),
(10,22),
(11,1),
(11,5),
(11,3),
(12,23),
(12,24),
(13,5),
(13,1),
(14,8),
(14,7),
(14,10),
(15,3),
(15,17),
(16,2),
(16,21),
(17,5);

INSERT INTO student_skills (user_id,skill_id) VALUES
(7,12),
(7,13),
(7,14),
(7,15),
(7,16),
(7,7),
(7,8),
(7,1),
(8,9),
(8,10),
(8,1),
(8,18),
(9,5),
(9,1),
(9,3),
(9,7),
(9,6);

INSERT INTO job_schedule (job_id,day_of_week,shift) VALUES
(1,1,'chieu'),
(1,2,'chieu'),
(1,3,'chieu'),
(1,4,'chieu'),
(1,5,'chieu'),
(1,6,'chieu'),
(1,7,'chieu'),
(1,1,'toi'),
(1,2,'toi'),
(1,3,'toi'),
(1,4,'toi'),
(1,5,'toi'),
(1,6,'toi'),
(1,7,'toi'),
(2,1,'sang'),
(2,2,'sang'),
(2,3,'sang'),
(2,4,'sang'),
(2,5,'sang'),
(2,6,'chieu'),
(2,7,'chieu'),
(3,1,'toi'),
(3,2,'toi'),
(3,3,'toi'),
(3,4,'toi'),
(3,5,'toi'),
(3,6,'toi'),
(3,7,'toi'),
(4,6,'sang'),
(4,7,'sang'),
(4,6,'chieu'),
(4,7,'chieu'),
(5,2,'chieu'),
(5,4,'chieu'),
(5,6,'chieu'),
(5,2,'toi'),
(5,4,'toi'),
(5,6,'toi'),
(6,2,'toi'),
(6,3,'toi'),
(6,5,'toi'),
(6,6,'chieu'),
(6,7,'chieu'),
(7,1,'sang'),
(7,2,'sang'),
(7,3,'sang'),
(7,4,'sang'),
(7,5,'sang'),
(7,1,'chieu'),
(7,2,'chieu'),
(7,3,'chieu'),
(7,4,'chieu'),
(7,5,'chieu'),
(8,2,'sang'),
(8,4,'sang'),
(8,2,'chieu'),
(8,4,'chieu'),
(8,6,'chieu'),
(9,1,'chieu'),
(9,2,'chieu'),
(9,3,'chieu'),
(9,4,'chieu'),
(9,5,'chieu'),
(10,6,'chieu'),
(10,7,'chieu'),
(10,6,'toi'),
(10,7,'toi'),
(11,6,'sang'),
(11,7,'sang'),
(11,6,'chieu'),
(11,7,'chieu'),
(12,1,'sang'),
(12,2,'sang'),
(12,3,'sang'),
(12,4,'sang'),
(12,5,'sang'),
(12,6,'sang'),
(12,7,'sang'),
(12,1,'toi'),
(12,2,'toi'),
(12,3,'toi'),
(12,4,'toi'),
(12,5,'toi'),
(13,1,'chieu'),
(13,2,'chieu'),
(13,3,'chieu'),
(13,4,'chieu'),
(13,5,'chieu'),
(13,6,'chieu'),
(13,7,'chieu'),
(13,6,'toi'),
(13,7,'toi'),
(14,2,'toi'),
(14,4,'toi'),
(14,6,'toi'),
(15,1,'toi'),
(15,2,'toi'),
(15,3,'toi'),
(15,4,'toi'),
(15,5,'toi'),
(16,6,'sang'),
(16,7,'sang'),
(17,6,'toi');

INSERT INTO student_availability (user_id,day_of_week,shift) VALUES
(7,1,'toi'),
(7,2,'toi'),
(7,3,'toi'),
(7,4,'toi'),
(7,5,'toi'),
(7,6,'toi'),
(7,7,'toi'),
(7,6,'sang'),
(7,7,'sang'),
(7,6,'chieu'),
(7,7,'chieu'),
(8,2,'chieu'),
(8,4,'chieu'),
(8,6,'chieu'),
(8,7,'chieu'),
(8,2,'toi'),
(8,4,'toi'),
(8,6,'toi'),
(9,1,'chieu'),
(9,2,'chieu'),
(9,3,'chieu'),
(9,4,'chieu'),
(9,5,'chieu'),
(9,6,'chieu'),
(9,7,'chieu'),
(9,6,'toi'),
(9,7,'toi');

INSERT INTO applications (job_id,student_id,message,status,created_at) VALUES
(1,7,'Em là sinh viên năm 3, có thể làm các buổi chiều và tối. Mong được thử việc ạ.','pending',DATE_SUB(NOW(), INTERVAL 20 HOUR)),
(7,7,'Em đã học PHP và MySQL, có đồ án web bán hàng. Em muốn thực tập để học thêm thực tế.','accepted',DATE_SUB(NOW(), INTERVAL 30 HOUR)),
(5,8,'Em có kinh nghiệm dạy kèm tiếng Anh cấp 2, rất mong được làm trợ giảng.','pending',DATE_SUB(NOW(), INTERVAL 10 HOUR)),
(3,9,'Em ở Vĩnh Long, có thể làm tối cả tuần.','accepted',DATE_SUB(NOW(), INTERVAL 40 HOUR)),
(1,8,'Em có thể làm tối thứ 2, 4, 6.','rejected',DATE_SUB(NOW(), INTERVAL 60 HOUR));

INSERT INTO saved_jobs (user_id,job_id) VALUES (7,8),(7,1),(8,6),(9,12);

-- Tin nhắn mẫu
INSERT INTO conversations (id,job_id,student_id,employer_id,created_at,last_message_at) VALUES
(1,2,7,2,DATE_SUB(NOW(), INTERVAL 5 HOUR),DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(2,5,8,4,DATE_SUB(NOW(), INTERVAL 30 HOUR),DATE_SUB(NOW(), INTERVAL 20 HOUR));
INSERT INTO messages (conversation_id,sender_id,body,created_at,read_at) VALUES
(1,7,'Chào chị, em muốn hỏi quán có yêu cầu kinh nghiệm pha chế không ạ?',DATE_SUB(NOW(), INTERVAL 5 HOUR),DATE_SUB(NOW(), INTERVAL 4 HOUR)),
(1,2,'Chào em, quán sẽ hướng dẫn từ đầu. Em có thể đến phỏng vấn chiều thứ 6 không?',DATE_SUB(NOW(), INTERVAL 1 HOUR),NULL),
(2,8,'Em chào trung tâm, em có thể thử dạy một buổi trước không ạ?',DATE_SUB(NOW(), INTERVAL 30 HOUR),DATE_SUB(NOW(), INTERVAL 29 HOUR)),
(2,4,'Được em nhé, thứ 4 tuần sau 17h em đến trung tâm gặp cô.',DATE_SUB(NOW(), INTERVAL 20 HOUR),DATE_SUB(NOW(), INTERVAL 19 HOUR));
