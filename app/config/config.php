<?php
// Cấu hình chung. Đổi thông tin kết nối CSDL ở đây nếu máy bạn khác mặc định của XAMPP.
return [
    'db' => [
        'host'    => getenv('PT_DB_HOST') ?: '127.0.0.1',
        'name'    => getenv('PT_DB_NAME') ?: 'parttime_db',
        'user'    => getenv('PT_DB_USER') ?: 'root',
        'pass'    => getenv('PT_DB_PASS') !== false ? getenv('PT_DB_PASS') : '', // XAMPP mặc định không có mật khẩu
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'PartTime Trà Vinh',
        'per_page' => 9,   // số tin mỗi trang ở danh sách việc làm
    ],
];
