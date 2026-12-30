<?php
/** Layout quản trị: giống layout chính nhưng có thêm thanh menu quản trị phía trên nội dung. */
ob_start();
require APP . '/views/partials/admin_nav.php';
echo $content;
echo '</div>';
$content = ob_get_clean();
require APP . '/views/layouts/main.php';
