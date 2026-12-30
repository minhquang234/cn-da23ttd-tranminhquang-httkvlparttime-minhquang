
<?php
/** Layout chung: head + header + nội dung + footer */

$appName = 'PartTime Trà Vinh';
$path = request_path();

$active = fn(string $prefix) =>
    ($prefix === '/' ? $path === '/' : strpos($path, $prefix) === 0)
    ? 'active' : '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="PartTime Trà Vinh - Website tìm kiếm việc làm thêm cho mọi người, đặc biệt là sinh viên, tại Trà Vinh và các khu vực lân cận.">

    <meta name="theme-color" content="#117c72">

    <title><?= e($title ?? $appName) ?> | <?= e($appName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?: 1 ?>" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<?php require APP . '/views/partials/header.php'; ?>

<main class="flex-grow-1">

    <?php
    $flashes = flash_pull();

    if ($flashes):
    ?>

        <div class="container pt-3">

            <?php foreach ($flashes as $f): 
                if ($f['message'] === '') continue;
            ?>

                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show mb-2" role="alert">

                    <?= e($f['message']) ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Đóng">
                    </button>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <?= $content ?>

</main>

<?php require APP . '/views/partials/footer.php'; ?>

<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/app.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/app.js') ?: 1 ?>"></script>

</body>
</html>
