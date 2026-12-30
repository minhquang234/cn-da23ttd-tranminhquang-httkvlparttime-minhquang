<?php
$expired = $job['deadline'] !== null && $job['deadline'] < date('Y-m-d');
$statusColors = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'closed' => 'secondary'];
?>
<div class="page-head">
  <div class="container py-3">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="<?= url('') ?>">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="<?= url('jobs') ?>">Việc làm</a></li>
      <li class="breadcrumb-item active"><?= e($job['category_name']) ?></li>
    </ol></nav>
  </div>
</div>

<div class="container py-4">
  <?php if ($isOwner && !$live): ?>
    <div class="alert alert-<?= $statusColors[$job['status']] ?? 'info' ?>">
      <b>Trạng thái: <?= e(JOB_STATUS[$job['status']] ?? $job['status']) ?>.</b>
      <?php if ($job['status'] === 'pending'): ?> Tin đang chờ quản trị viên kiểm duyệt, chưa hiển thị công khai.<?php endif; ?>
      <?php if ($job['status'] === 'rejected'): ?> Lý do: <?= e($job['reject_reason']) ?><?php endif; ?>
    </div>
  <?php elseif (!$live): ?>
    <div class="alert alert-secondary">Tin tuyển dụng này đã đóng hoặc hết hạn nộp hồ sơ.</div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card-soft p-4 mb-3">
        <div class="d-flex gap-3 align-items-start">
          <div class="avatar avatar-lg"><?= e(initial($job['company_name'])) ?></div>
          <div class="flex-grow-1">
            <h1 class="h3 mb-1"><?= e($job['title']) ?></h1>
            <div class="section-sub mb-2"><?= e($job['company_name']) ?></div>
            <div class="d-flex flex-wrap gap-2">
              <span class="chip chip-gray"><?= e($job['area_name']) ?></span>
              <span class="chip chip-gray"><?= e($job['category_name']) ?></span>
              <span class="chip chip-gray">Đăng <?= e(time_ago($job['created_at'])) ?></span>
            </div>
          </div>
        </div>
      </div>

      <div class="card-soft p-4 mb-3">
        <h5>Mô tả công việc</h5>
        <p class="prose mb-0"><?= e($job['description']) ?></p>
        <?php if (trim((string)$job['requirements']) !== ''): ?>
          <h5 class="mt-4">Yêu cầu</h5>
          <p class="prose mb-0"><?= e($job['requirements']) ?></p>
        <?php endif; ?>
        <?php if ($skills): ?>
          <h5 class="mt-4">Kỹ năng liên quan</h5>
          <div class="d-flex flex-wrap gap-2"><?php foreach ($skills as $s): ?><span class="chip"><?= e($s) ?></span><?php endforeach; ?></div>
        <?php endif; ?>
      </div>

      <div class="card-soft p-4 mb-3">
        <h5 class="mb-3">Lịch làm việc</h5>
        <?php $checked = $schedule; $readonly = true; require APP . '/views/partials/schedule_grid.php'; ?>
      </div>

      <div class="card-soft p-4">
        <h5>Về nhà tuyển dụng</h5>
        <div class="fw-semibold"><?= e($job['company_name']) ?></div>
        <?php if ($job['company_address']): ?><div class="meta mb-2"><?= e($job['company_address']) ?></div><?php endif; ?>
        <p class="prose mb-0 section-sub"><?= e($job['company_desc']) ?></p>
      </div>
    </div>

    <!-- Cột phải: tóm tắt + ứng tuyển -->
    <aside class="col-lg-4">
      <div class="card-soft p-4 mb-3">
        <div class="meta">Mức lương</div>
        <div class="salary fs-4 mb-3"><?= e(salary_range((int)$job['salary_min'], (int)$job['salary_max'])) ?></div>
        <ul class="list-unstyled mb-3">
          <li class="mb-2">Cần tuyển: <b><?= (int)$job['slots'] ?></b> người</li>
          <li class="mb-2">Hạn nộp: <b><?= $job['deadline'] ? e(date_vn($job['deadline'])) : 'Không giới hạn' ?></b><?= $expired ? ' <span class="text-danger">(đã hết hạn)</span>' : '' ?></li>
          <li class="mb-2">Địa điểm: <b><?= e($job['address'] ?: $job['area_name']) ?></b></li>
          <li><?= (int)$job['views'] ?> lượt xem</li>
        </ul>

        <?php if (!empty($match)): $sc = $match['score']; ?>
          <div class="match-box mb-3">
            <span class="match-badge <?= $sc >= 60 ? 'high' : ($sc >= 40 ? 'mid' : 'low') ?>"><?= $sc ?>% phù hợp với bạn</span>
            <ul class="match-why mt-2"><?php foreach ($match['why'] as $w): ?><li><i class="bi bi-check2"></i> <?= e($w) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endif; ?>

        <?php if ($user && $user['role'] === 'student'): ?>
          <?php if ($applied): ?>
            <div class="alert alert-success mb-2 py-2">Bạn đã ứng tuyển tin này.</div>
            <a href="<?= url('my-applications') ?>" class="btn btn-outline-primary w-100">Xem đơn ứng tuyển</a>
          <?php elseif ($live): ?>
            <form method="post" action="<?= url('jobs/' . (int)$job['id'] . '/apply') ?>">
              <?= csrf_field() ?>
              <label class="form-label fw-semibold" for="message">Lời nhắn cho nhà tuyển dụng</label>
              <textarea id="message" name="message" class="form-control mb-3" rows="4" maxlength="1000"
                        placeholder="Giới thiệu ngắn về bản thân, thời gian có thể làm việc…"></textarea>
              <button class="btn btn-primary w-100 py-2">Ứng tuyển ngay</button>
            </form>
          <?php endif; ?>
          <?php if (in_array($job['status'], ['approved', 'closed'], true)): ?>
            <form method="post" action="<?= url('jobs/' . (int)$job['id'] . '/chat') ?>" class="mt-2">
              <?= csrf_field() ?>
              <button class="btn btn-outline-primary w-100">Nhắn tin cho nhà tuyển dụng</button>
            </form>
          <?php endif; ?>
          <form method="post" action="<?= url('jobs/' . (int)$job['id'] . '/save') ?>" class="mt-2">
            <?= csrf_field() ?>
            <button class="btn btn-light border w-100"><i class="bi bi-bookmark<?= $saved ? '-fill text-warning' : '' ?>"></i> <?= $saved ? 'Bỏ lưu' : 'Lưu việc này' ?></button>
          </form>
        <?php elseif (!$user): ?>
          <a href="<?= url('login') ?>" class="btn btn-primary w-100 py-2 mb-2">Đăng nhập để ứng tuyển</a>
          <div class="meta text-center">Chưa có tài khoản? <a href="<?= url('register') ?>">Đăng ký tìm việc</a></div>
        <?php elseif ($user['role'] === 'employer' && $isOwner): ?>
          <a href="<?= url('employer/jobs/' . (int)$job['id'] . '/applicants') ?>" class="btn btn-primary w-100 mb-2">Xem ứng viên</a>
          <a href="<?= url('employer/jobs/' . (int)$job['id'] . '/edit') ?>" class="btn btn-outline-primary w-100">Sửa tin</a>
        <?php endif; ?>
      </div>
    </aside>
  </div>
</div>
