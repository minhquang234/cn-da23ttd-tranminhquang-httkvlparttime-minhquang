# PartTime Trà Vinh

Ứng dụng web hỗ trợ kết nối sinh viên tìm việc làm bán thời gian với nhà tuyển dụng tại Trà Vinh. Đây là đồ án chuyên ngành được phát triển bằng PHP và MySQL/MariaDB.

## Chức năng chính

- Đăng ký, đăng nhập và quản lý tài khoản theo vai trò sinh viên, nhà tuyển dụng, quản trị viên.
- Tìm kiếm, xem chi tiết, lưu và ứng tuyển việc làm.
- Quản lý hồ sơ sinh viên, kỹ năng, lịch rảnh và gợi ý việc làm.
- Nhà tuyển dụng quản lý hồ sơ, tin tuyển dụng và hồ sơ ứng viên.
- Trao đổi tin nhắn giữa sinh viên và nhà tuyển dụng.
- Quản trị danh mục, người dùng và tin tuyển dụng.

## Công nghệ

- PHP (không dùng framework), HTML, CSS, JavaScript.
- MySQL/MariaDB, mã hóa ký tự `utf8mb4`.
- Bootstrap và Bootstrap Icons (bản vendor được lưu trong `public/assets/vendor/`).
- XAMPP/Apache để chạy cục bộ.

## Cấu trúc repository

- `app/`: mã nguồn ứng dụng (cấu hình, bộ điều khiển, mô hình, thành phần lõi và giao diện).
- `public/`: điểm vào web và tài nguyên tĩnh CSS, JavaScript, thư viện giao diện.
- `database/`: tập lệnh SQL tạo cơ sở dữ liệu và nâng cấp phiên bản.
- `setup/`: hướng dẫn cài đặt, cấu hình và chạy thử.
- `progress-report/`: báo cáo tiến độ thực tế, cập nhật định kỳ; xem [báo cáo](progress-report/2026-12-30.md).
- `thesis/`: tài liệu đồ án; gồm `doc/`, `pdf/`, `html/`, `abs/` và `refs/` theo quy định.

Các thư mục `app/`, `public/` và `database/` là cách tổ chức mã nguồn phù hợp với ứng dụng hiện tại; nội quy cho phép tổ chức thư mục nguồn hợp lý, không bắt buộc phải đổi tên thành `src/` (tài liệu ghi `scr`). Không đổi tên các thư mục này vì chương trình đang tham chiếu trực tiếp đến chúng.

## Cài đặt nhanh

Xem hướng dẫn chi tiết tại [`setup/README.md`](setup/README.md). Tóm tắt:

1. Đặt repository trong thư mục web của XAMPP, ví dụ `C:\xampp\htdocs\parttime`.
2. Khởi động Apache và MySQL; tạo cơ sở dữ liệu bằng cách import `database/parttime_db.sql` qua phpMyAdmin.
3. Kiểm tra thông tin kết nối trong `app/config/config.php` hoặc thiết lập các biến môi trường `PT_DB_HOST`, `PT_DB_NAME`, `PT_DB_USER`, `PT_DB_PASS`.
4. Mở `http://localhost/parttime/` trên trình duyệt.

`database/parttime_db.sql` tạo lại các bảng và nạp dữ liệu demo; sao lưu dữ liệu trước khi import lại. Các file `upgrade_v2.sql` và `upgrade_v3.sql` chỉ dành cho cơ sở dữ liệu phiên bản cũ theo ghi chú trong từng file.

## Báo cáo và tài liệu đồ án

- Báo cáo tiến độ phải được cập nhật định kỳ trong `progress-report/` và commit cùng nội dung công việc đã thực hiện.
- Lưu báo cáo và tài liệu thật trong `thesis/` theo đúng định dạng thư mục; xem [hướng dẫn tổ chức và trình bày](thesis/README.md).
- Cập nhật README khi thay đổi cách cài đặt, chức năng hoặc cấu trúc dự án.

## Tác giả và liên hệ

- Sinh viên: Trần Minh Quang
- Email: mjnhquang357@gmail.com
- Điện thoại: 0344 922 256
- Repository: https://github.com/minhquang234/cn-da23ttd-tranminhquang-httkvlparttime-minhquang
