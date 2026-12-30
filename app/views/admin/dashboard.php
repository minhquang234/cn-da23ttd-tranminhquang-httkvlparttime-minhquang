<h1 class="h3 mb-3">Tổng quan hệ thống</h1>
<div class="row g-3 mb-4">
  <?php foreach ([
    ['Người tìm việc', $stats['students'], 'bi-mortarboard'], ['Nhà tuyển dụng', $stats['employers'], 'bi-shop'],
    ['Tổng số tin', $stats['jobs'], 'bi-briefcase'], ['Tin chờ duyệt', $stats['pending'], 'bi-hourglass-split'],
    ['Lượt ứng tuyển', $stats['applications'], 'bi-send-check'],
  ] as [$label, $n, $icon]): ?>
    <div class="col-6 col-lg"><div class="stat-card"><div class="meta"><i class="bi <?= $icon ?>"></i> <?= e($label) ?></div><div class="num"><?= (int)$n ?></div></div></div>
  <?php endforeach; ?>
</div>

<div class="card-soft">
  <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
    <h5 class="mb-0">Tin chờ kiểm duyệt</h5>
    <a href="<?= url('admin/jobs?status=pending') ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
  </div>
  <?php if ($pending): ?>
    <div class="list-group list-group-flush">
      <?php foreach ($pending as $j): ?>
        <a class="list-group-item list-group-item-action d-flex justify-content-between" href="<?= url('jobs/' . (int)$j['id']) ?>">
          <span><b><?= e($j['title']) ?></b> <span class="meta">· <?= e($j['company_name']) ?></span></span>
          <span class="meta"><?= e(time_ago($j['created_at'])) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty py-4"><i class="bi bi-check2-circle"></i><p class="mt-2 mb-0">Không có tin nào đang chờ duyệt.</p></div>
  <?php endif; ?>
</div>
