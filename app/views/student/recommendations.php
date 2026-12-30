<div class="page-head"><div class="container py-4">
  <h1 class="h3 mb-1">Việc phù hợp với bạn</h1>
  <div class="section-sub">Hệ thống loại các tin không hợp lịch, quá xa hoặc lương quá thấp, rồi xếp hạng theo kỹ năng, lịch, khoảng cách và lương mong muốn.</div>
</div></div>
<div class="container py-4">
  <?php if (!$hasData): ?>
    <div class="card-soft empty"><i class="bi bi-person-lines-fill"></i>
      <h5 class="mt-3">Hồ sơ của bạn chưa có thông tin để gợi ý</h5>
      <p>Hãy khai báo kỹ năng, lịch rảnh, khu vực và mức lương mong muốn.</p>
      <a href="<?= url('profile') ?>" class="btn btn-primary">Hoàn thiện hồ sơ</a></div>
  <?php else: ?>
    <!-- Tóm tắt dữ liệu hồ sơ đang dùng để gợi ý -->
    <div class="card-soft p-3 mb-4 d-flex flex-wrap gap-3 align-items-center">
      <span class="meta fw-semibold">Đang gợi ý dựa trên:</span>
      <span class="chip"><?= $ctx['skills'] ? count($ctx['skills']) . ' kỹ năng' : 'chưa có kỹ năng' ?></span>
      <span class="chip"><?= $ctx['slots'] ? count($ctx['slots']) . ' ca rảnh' : 'chưa có lịch rảnh' ?></span>
      <span class="chip"><?= $ctx['area'] ? e($ctx['area']['name']) : 'chưa chọn khu vực' ?></span>
      <span class="chip"><?= $ctx['expected'] ? e(money($ctx['expected'])) . '/giờ' : 'chưa có mức lương' ?></span>
      <a href="<?= url('profile') ?>" class="ms-auto small">Chỉnh hồ sơ </a>
    </div>

    <?php if ($jobs): ?>
      <div class="row g-3">
        <?php foreach ($jobs as $job): ?>
          <div class="col-md-6 col-lg-4"><?php require APP . '/views/partials/job_card.php'; ?></div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card-soft empty"><i class="bi bi-emoji-neutral"></i>
        <h5 class="mt-3">Chưa có tin nào phù hợp</h5>
        <p>Thử mở rộng lịch rảnh hoặc hạ mức lương mong muốn trong hồ sơ.</p>
        <a href="<?= url('jobs') ?>" class="btn btn-outline-primary">Xem tất cả việc làm</a></div>
    <?php endif; ?>
  <?php endif; ?>
</div>
