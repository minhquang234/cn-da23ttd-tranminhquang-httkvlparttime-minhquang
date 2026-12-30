<?php $badge = ['pending' => 'warning text-dark', 'accepted' => 'success', 'rejected' => 'danger']; ?>
<div class="page-head"><div class="container py-4">
  <a href="<?= url('employer') ?>" class="small">Quay lại danh sách tin</a>
  <h1 class="h3 mt-1 mb-1">Ứng viên: <?= e($job['title']) ?></h1>
  <div class="section-sub"><?= count($apps) ?> hồ sơ ứng tuyển · cần tuyển <?= (int)$job['slots'] ?> người</div>
</div></div>
<div class="container py-4">
  <?php if ($apps): ?>
    <div class="row g-3">
      <?php foreach ($apps as $a): $skills = $skillMap[$a['student_id']] ?? []; ?>
        <div class="col-lg-6">
          <div class="card-soft p-4 h-100">
            <div class="d-flex gap-3">
              <div class="avatar"><?= e(initial($a['full_name'])) ?></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between gap-2">
                  <div><div class="fw-bold"><?= e($a['full_name']) ?></div>
                    <div class="meta"><?= e(trim(($a['major'] ?? '') . ' – ' . ($a['school'] ?? ''), ' –')) ?></div></div>
                  <span class="badge bg-<?= $badge[$a['status']] ?> align-self-start"><?= e(APP_STATUS[$a['status']]) ?></span>
                </div>
                <div class="meta mt-2">
                  <a href="mailto:<?= e($a['email']) ?>"><?= e($a['email']) ?></a>
                  <?php if ($a['phone']): ?> · <?= e($a['phone']) ?><?php endif; ?>
                </div>
                <div class="meta">
                  <?php if ($a['area_name']): ?><?= e($a['area_name']) ?><?php endif; ?>
                  <?php if ($a['expected_salary']): ?> · Mong muốn <?= e(money((int)$a['expected_salary'])) ?>/giờ<?php endif; ?>
                </div>
                <?php if ($skills): ?><div class="d-flex flex-wrap gap-1 mt-2"><?php foreach ($skills as $s): ?><span class="chip"><?= e($s) ?></span><?php endforeach; ?></div><?php endif; ?>
                <?php if (trim((string)$a['message']) !== ''): ?>
                  <div class="mt-3 p-3 rounded-3" style="background:#f6faf9"><div class="meta mb-1">Lời nhắn</div><div class="prose"><?= e($a['message']) ?></div></div>
                <?php endif; ?>
                <div class="d-flex gap-2 mt-3 align-items-center">
                  <?php foreach (['accepted' => ['Nhận', 'btn-primary'], 'rejected' => ['Từ chối', 'btn-light border text-danger'], 'pending' => ['Đặt lại chờ', 'btn-light border']] as $st => [$lbl, $cls]):
                    if ($a['status'] === $st) continue; ?>
                    <form method="post" action="<?= url('employer/applications/' . (int)$a['id'] . '/status') ?>" class="m-0">
                      <?= csrf_field() ?><input type="hidden" name="status" value="<?= $st ?>">
                      <button class="btn btn-sm <?= $cls ?>"><?= e($lbl) ?></button>
                    </form>
                  <?php endforeach; ?>
                  <form method="post" action="<?= url('employer/applications/' . (int)$a['id'] . '/chat') ?>" class="m-0">
                    <?= csrf_field() ?><button class="btn btn-sm btn-outline-primary">Nhắn tin</button>
                  </form>
                  <span class="meta ms-auto">Nộp <?= e(time_ago($a['created_at'])) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-person-plus"></i><h5 class="mt-3">Chưa có ứng viên nào</h5><p class="mb-0">Khi có người ứng tuyển, hồ sơ sẽ hiện ở đây.</p></div>
  <?php endif; ?>
</div>
