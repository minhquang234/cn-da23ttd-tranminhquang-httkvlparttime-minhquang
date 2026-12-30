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

- `app/`: mã nguồn ứng dụng gồm cấu hình, controllers, models, core và views.
- `public/`: front controller, CSS, JavaScript và thư viện giao diện tĩnh.
- `database/`: SQL tạo cơ sở dữ liệu và các tập lệnh nâng cấp.
- `setup/`: hướng dẫn cài đặt và chạy thử.
- `progress-report/`: nơi lưu báo cáo tiến độ hằng tuần.
- `thesis/`: nơi lưu tài liệu đồ án theo các định dạng được Khoa yêu cầu.

Cấu trúc hiện tại giữ nguyên cách tổ chức mã nguồn của ứng dụng (`app/`, `public/`, `database/`); không đổi tên hoặc di chuyển thành `src/` vì front controller và cấu hình đang tham chiếu trực tiếp các đường dẫn này.

## Cài đặt nhanh

Xem hướng dẫn chi tiết tại [`setup/README.md`](setup/README.md). Tóm tắt:

1. Đặt repository trong thư mục web của XAMPP, ví dụ `C:\xampp\htdocs\parttime`.
2. Khởi động Apache và MySQL; tạo cơ sở dữ liệu bằng cách import `database/parttime_db.sql` qua phpMyAdmin.
3. Kiểm tra thông tin kết nối trong `app/config/config.php` hoặc thiết lập các biến môi trường `PT_DB_HOST`, `PT_DB_NAME`, `PT_DB_USER`, `PT_DB_PASS`.
4. Mở `http://localhost/parttime/` trên trình duyệt.

`database/parttime_db.sql` tạo lại các bảng và nạp dữ liệu demo; sao lưu dữ liệu trước khi import lại. Các file `upgrade_v2.sql` và `upgrade_v3.sql` chỉ dành cho cơ sở dữ liệu phiên bản cũ theo ghi chú trong từng file.

## Báo cáo và tài liệu đồ án

- Báo cáo tiến độ thực tế cần được bổ sung định kỳ trong `progress-report/`; không đưa báo cáo mẫu hoặc thông tin chưa xác minh vào repository.
- Lưu báo cáo đồ án trong `thesis/` theo các thư mục `doc/`, `pdf/`, `html/`, `abs/` và `refs/` khi có tài liệu tương ứng.
- Cập nhật README khi thay đổi cách cài đặt, chức năng hoặc cấu trúc dự án.

## Tác giả và liên hệ

- Sinh viên: Trần Minh Quang
- Email: mjnhquang357@gmail.com
- Điện thoại: bổ sung số liên hệ trước khi nộp repository cho Khoa.
- Repository: https://github.com/minhquang234/cn-da23ttd-tranminhquang-httkvlparttime-minhquang
