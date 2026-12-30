<?php
/** Các hàm tiện ích dùng ở mọi nơi (đặc biệt trong View). */

const DAYS   = [1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7', 7 => 'CN'];
const SHIFTS = ['sang' => 'Sáng', 'chieu' => 'Chiều', 'toi' => 'Tối'];
const APP_STATUS = ['pending' => 'Chờ duyệt', 'accepted' => 'Được nhận', 'rejected' => 'Từ chối'];
const JOB_STATUS = ['pending' => 'Chờ kiểm duyệt', 'approved' => 'Đang tuyển', 'rejected' => 'Bị từ chối', 'closed' => 'Đã đóng'];

/** Chống XSS: luôn bọc dữ liệu người dùng bằng e() khi in ra HTML. */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Thư mục gốc của web (vd: /parttime/public), tự tính nên đặt ở đâu cũng chạy. */
function base_path(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (basename($script) !== 'index.php') {
        return '';
    }
    return rtrim(str_replace('\\', '/', dirname($script)), '/');
}

/** Đường dẫn (path) của request hiện tại, đã bỏ phần base. Vd "/jobs/5". */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }
    return '/' . trim($path, '/');
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

// ---------- CSRF: mỗi form POST phải kèm token để chặn giả mạo request ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent  = $_POST['_csrf'] ?? '';
    $known = $_SESSION['csrf'] ?? '';
    // Phải có token trong phiên VÀ khớp với token form gửi lên (chuỗi rỗng không được chấp nhận)
    if ($known === '' || !is_string($sent) || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ. Hãy quay lại và thử lại.');
    }
}

// ---------- Flash message: thông báo hiện 1 lần sau khi chuyển trang ----------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_pull(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/** Giữ lại giá trị đã nhập khi form báo lỗi. */
function old(string $key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

function old_set(array $data): void
{
    $_SESSION['old'] = $data;
}

function old_clear(): void
{
    unset($_SESSION['old']);
}

// ---------- Định dạng ----------
function money(?int $n): string
{
    return number_format((int)$n, 0, ',', '.') . 'đ';
}

function salary_range(?int $min, ?int $max): string
{
    if ($min && $max && $min !== $max) {
        return money($min) . ' – ' . money($max) . '/giờ';
    }
    return money($max ?: $min) . '/giờ';
}

function time_ago(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 3600)   return max(1, intdiv($diff, 60)) . ' phút trước';
    if ($diff < 86400)  return intdiv($diff, 3600) . ' giờ trước';
    if ($diff < 2592000) return intdiv($diff, 86400) . ' ngày trước';
    return date('d/m/Y', strtotime($datetime));
}

function date_vn(?string $date): string
{
    return $date ? date('d/m/Y', strtotime($date)) : '';
}

/** Chữ cái đầu của tên – dùng làm avatar tròn. */
function initial(string $name): string
{
    return mb_strtoupper(mb_substr(trim($name) ?: '?', 0, 1));
}

/** Rút gọn đoạn văn bản dài. */
function excerpt(string $text, int $len = 110): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text));
    return mb_strlen($text) > $len ? mb_substr($text, 0, $len - 1) . '…' : $text;
}

/** Tên ngắn gọn của các ca: "Sáng, Tối". */
function shift_labels(array $shifts): string
{
    $out = [];
    foreach (SHIFTS as $key => $label) {
        if (in_array($key, $shifts, true)) $out[] = $label;
    }
    return implode(', ', $out);
}

/** Tạo link phân trang giữ nguyên các bộ lọc đang chọn. */
function page_url(int $page): string
{
    $q = $_GET;
    $q['page'] = $page;
    return url(request_path()) . '?' . http_build_query($q);
}


/** Nhãn ngày cho dải phân cách trong khung chat: Hôm nay / Hôm qua / dd/mm/yyyy. */
function chat_day_label(int $ts): string
{
    $day = date('Y-m-d', $ts);
    if ($day === date('Y-m-d')) return 'Hôm nay';
    if ($day === date('Y-m-d', strtotime('-1 day'))) return 'Hôm qua';
    return date('d/m/Y', $ts);
}
