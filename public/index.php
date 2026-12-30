<?php
/**
 * FRONT CONTROLLER – mọi request đều đi qua file này.
 * Việc của nó: khởi động ứng dụng -> nạp route -> gọi đúng Controller.
 */

// Khi chạy bằng "php -S" (server tích hợp), file tĩnh (css, js, ảnh) trả về nguyên bản
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

require APP . '/core/helpers.php';

// Tự động nạp class: gặp "JobController" sẽ tìm trong core/, controllers/, models/
spl_autoload_register(function (string $class) {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $path = APP . "/$dir/$class.php";
        if (is_file($path)) {
            require $path;
            return;
        }
    }
});

$router = new Router();
require APP . '/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], request_path());
