# Cài đặt và chạy PartTime Trà Vinh

## Yêu cầu

- XAMPP có Apache, PHP và MySQL/MariaDB.
- Trình duyệt web hiện đại.

## Các bước cài đặt trên Windows

1. Clone hoặc giải nén dự án vào `C:\xampp\htdocs\parttime`.
2. Mở XAMPP Control Panel, khởi động Apache và MySQL.
3. Mở `http://localhost/phpmyadmin`, chọn **Import**, chọn `database/parttime_db.sql` trong dự án và thực hiện import. Script tạo cơ sở dữ liệu `parttime_db` và dữ liệu demo.
4. Mở `app/config/config.php`. Mặc định cấu hình phù hợp với XAMPP mới: host `127.0.0.1`, database `parttime_db`, user `root`, mật khẩu rỗng. Nếu môi trường khác, sửa cấu hình hoặc đặt các biến môi trường `PT_DB_HOST`, `PT_DB_NAME`, `PT_DB_USER`, `PT_DB_PASS`.
5. Truy cập `http://localhost/parttime/`. Trang gốc chuyển tiếp vào thư mục `public/`.

## Chạy bằng PHP development server (tùy chọn)

Từ thư mục gốc dự án, chạy PHP built-in server với document root là `public`, sau đó mở địa chỉ localhost mà PHP hiển thị. Server này chỉ phù hợp phát triển cục bộ, không dùng triển khai production.

## Lưu ý dữ liệu

`database/parttime_db.sql` có lệnh xóa và tạo lại các bảng trước khi nạp dữ liệu demo. Sao lưu cơ sở dữ liệu trước khi import nếu đang có dữ liệu cần giữ. Các tập lệnh nâng cấp có hướng dẫn sử dụng riêng ở đầu file; không chạy chúng trên cơ sở dữ liệu mới đã tạo từ file SQL chính nếu không cần nâng cấp.

Không lưu mật khẩu thật hoặc thông tin kết nối của môi trường production vào Git. Tạo tài khoản demo riêng khi cần trình diễn và thay đổi mật khẩu mặc định trước khi triển khai.
