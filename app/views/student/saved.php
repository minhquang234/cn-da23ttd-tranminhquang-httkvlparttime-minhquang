<div class="page-head"><div class="container py-4"><h1 class="h3 mb-0">Việc đã lưu</h1></div></div>
<div class="container py-4">
  <?php if ($jobs): ?>
    <div class="row g-3">
      <?php foreach ($jobs as $job): ?>
        <div class="col-md-6 col-lg-4"><?php require APP . '/views/partials/job_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-bookmark"></i><h5 class="mt-3">Chưa có tin nào được lưu</h5>
      <p>Bấm biểu tượng đánh dấu trên mỗi tin để lưu lại xem sau.</p>
      <a href="<?= url('jobs') ?>" class="btn btn-primary">Xem việc làm</a></div>
  <?php endif; ?>
</div>
