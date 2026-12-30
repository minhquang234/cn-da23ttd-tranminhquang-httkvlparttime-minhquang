  <?php
// Icon theo mã ngành (id trong bảng categories); ngành mới thêm sẽ dùng icon mặc định 'bi-tag'
$icons = [1 => 'bi-cup-hot', 2 => 'bi-bag-check', 3 => 'bi-mortarboard', 4 => 'bi-megaphone', 5 => 'bi-laptop', 6 => 'bi-bicycle', 7 => 'bi-file-earmark-spreadsheet', 8 => 'bi-stars'];
?>
<!-- Hero + ô tìm kiếm -->
<section class="hero">
  <div class="container py-5">
    <div class="row align-items-center py-lg-4">
      <div class="col-lg-7">
        <span class="chip mb-3">Tin tuyển dụng được kiểm duyệt</span>
        <h1 class="mb-3">Tìm việc làm thêm <span>phù hợp</span></h1>
<p class="section-sub fs-5 mb-4">
    Khám phá việc làm bán thời gian tại Trà Vinh và Vĩnh Long.
    Tìm kiếm công việc phù hợp với kỹ năng, thời gian và mức lương mong muốn.
</p>

        <form action="<?= url('jobs') ?>" method="get" class="search-box">
          <div class="row g-0 align-items-center">
            <div class="col-md-5 d-flex align-items-center px-2">
              
              <input type="text" name="q" class="form-control ps-3" placeholder="Vị trí, kỹ năng, tên quán…" aria-label="Từ khóa">
            </div>
            <div class="col-md-4 divider d-flex align-items-center px-2">
              
              <select name="area" class="form-select ps-3" aria-label="Khu vực">
                <option value="">Tất cả khu vực</option>
                <?php foreach ($areas as $a): ?><option value="<?= (int)$a['id'] ?>"><?= e($a['name']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3 p-1"><button class="btn btn-primary w-100 py-2">Tìm việc</button></div>
          </div>
        </form>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <span class="stat-pill"><b><?= (int)$stats['jobs'] ?></b> việc đang tuyển</span>
          <span class="stat-pill"><b><?= (int)$stats['employers'] ?></b> nhà tuyển dụng</span>
          <span class="stat-pill"><b><?= (int)$stats['students'] ?></b> người tìm việc</span>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-art"><?php require APP . '/views/partials/hero_art.php'; ?></div>
      </div>
    </div>
  </div>
</section>

<?php if ($user && $user['role'] === 'student'): ?>
<!-- Việc phù hợp với người tìm việc đã đăng nhập -->
<section class="container pt-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div><h2 class="section-title mb-1">Việc phù hợp với bạn</h2>
      <div class="section-sub">Dựa trên kỹ năng, lịch rảnh, khu vực và mức lương mong muốn trong hồ sơ</div></div>
    <a href="<?= url('recommendations') ?>" class="btn btn-outline-primary btn-sm">Xem tất cả </a>
  </div>
  <?php if ($recommended): ?>
    <div class="row g-3">
      <?php foreach ($recommended as $job): ?>
        <div class="col-md-6 col-lg-4"><?php require APP . '/views/partials/job_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card-soft p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span class="section-sub">Hãy hoàn thiện hồ sơ (kỹ năng, lịch rảnh, khu vực) để nhận gợi ý việc làm.</span>
      <a href="<?= url('profile') ?>" class="btn btn-primary btn-sm">Cập nhật hồ sơ</a>
    </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<!-- Ngành nghề -->
<section class="container pt-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div><h2 class="section-title mb-1">Ngành nghề phổ biến</h2><div class="section-sub">Chọn nhanh lĩnh vực bạn quan tâm</div></div>
  </div>
  <div class="row g-3">
    <?php foreach ($categories as $c): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <a class="cat-tile" href="<?= url('jobs?category=' . (int)$c['id']) ?>">
          <span class="cat-icon"><i class="bi <?= $icons[(int)$c['id']] ?? 'bi-tag' ?>"></i></span>
          <span><b class="d-block"><?= e($c['name']) ?></b><span class="meta"><?= (int)$c['job_count'] ?> việc làm</span></span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Việc mới -->
<section class="container pt-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div><h2 class="section-title mb-1">Việc làm mới nhất</h2><div class="section-sub">Cập nhật liên tục từ các nhà tuyển dụng trong khu vực</div></div>
    <a href="<?= url('jobs') ?>" class="btn btn-outline-primary btn-sm">Xem tất cả </a>
  </div>
  <?php if ($jobs): ?>
    <div class="row g-3">
      <?php foreach ($jobs as $job): ?>
        <div class="col-md-6 col-lg-4"><?php require APP . '/views/partials/job_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">Chưa có tin tuyển dụng nào.</p></div>
  <?php endif; ?>
</section>

<!-- Cách hoạt động -->
<section class="container pt-5">
  <h2 class="section-title mb-3">Cách hoạt động</h2>
  <div class="row g-3">
    <?php foreach ([
      ['Tạo hồ sơ', 'Khai báo kỹ năng, ca rảnh, khu vực và mức lương mong muốn một lần duy nhất.'],
      ['Tìm và lọc', 'Tìm theo từ khóa, ngành nghề, khu vực, ca làm và mức lương theo giờ.'],
      ['Ứng tuyển nhanh', 'Gửi hồ sơ chỉ với một lần bấm và theo dõi trạng thái ngay trên hệ thống.'],
    ] as $i => [$t, $d]): ?>
      <div class="col-md-4">
        <div class="card-soft p-4 h-100 d-flex gap-3">
          <div class="step-no"><?= $i + 1 ?></div>
          <div><h5 class="mb-1"><?= e($t) ?></h5><p class="section-sub mb-0"><?= e($d) ?></p></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Kêu gọi nhà tuyển dụng -->
<?php if (!$user || $user['role'] !== 'employer'): ?>
<section class="container pt-5">
  <div class="cta-band p-4 p-lg-5">
    <div class="row align-items-center g-3">
      <div class="col-md-8">
        <h3 class="mb-1">Bạn đang cần tuyển nhân viên part-time?</h3>
        <div class="opacity-75 mb-3">Đăng tin miễn phí và tiếp cận ứng viên trong khu vực.</div>
        <a href="<?= url('register?role=employer') ?>" class="btn btn-accent btn-lg">Đăng tin tuyển dụng</a>
      </div>
      <div class="col-md-4 d-none d-md-block text-end"><div class="cta-art"><?php require APP . '/views/partials/cta_art.php'; ?></div></div>
    </div>
  </div>
</section>
<?php endif; ?>
