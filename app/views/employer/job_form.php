<?php
$v = fn(string $k, $d = '') => $values[$k] ?? $d;
$embedded = $embedded ?? false;    // true khi quản trị viên sửa tin (nằm trong layout admin)
$cancel   = $cancel ?? 'employer';
?>
<?php if ($embedded): ?>
  <h1 class="h3 mb-3"><?= e($title) ?></h1>
<?php else: ?>
<div class="page-head"><div class="container py-4"><h1 class="h3 mb-0"><?= e($title) ?></h1>
  <?php if ($job): ?><div class="section-sub">Sau khi sửa, tin sẽ được kiểm duyệt lại trước khi hiển thị.</div><?php endif; ?></div></div>
<?php endif; ?>
<div class="<?= $embedded ? '' : 'container py-4' ?>">
  <?php if ($errors): ?>
    <div class="alert alert-danger"><b>Vui lòng kiểm tra lại:</b><ul class="mb-0">
      <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <form method="post" action="<?= url($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card-soft p-4 h-100">
          <h5 class="mb-3">Thông tin công việc</h5>
          <div class="mb-3"><label class="form-label" for="title">Tiêu đề *</label>
            <input class="form-control" id="title" name="title" value="<?= e($v('title')) ?>" maxlength="150" required placeholder="VD: Nhân viên phục vụ quán cà phê"></div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label" for="category_id">Ngành nghề *</label>
              <select class="form-select" id="category_id" name="category_id" required>
                <option value="">– Chọn –</option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?= (int)$c['id'] ?>" <?= (int)$v('category_id') === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label" for="area_id">Khu vực *</label>
              <select class="form-select" id="area_id" name="area_id" required>
                <option value="">– Chọn –</option>
                <?php foreach ($areas as $a): ?>
                  <option value="<?= (int)$a['id'] ?>" <?= (int)$v('area_id') === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
                <?php endforeach; ?></select></div>
          </div>
          <div class="mb-3"><label class="form-label" for="address">Địa chỉ làm việc</label>
            <input class="form-control" id="address" name="address" value="<?= e($v('address')) ?>" maxlength="255"></div>
          <div class="row g-3 mb-3">
            <div class="col-sm-6"><label class="form-label" for="salary_min">Lương tối thiểu (đ/giờ) *</label>
              <input type="number" class="form-control" id="salary_min" name="salary_min" min="1000" step="500" value="<?= e($v('salary_min')) ?>" required></div>
            <div class="col-sm-6"><label class="form-label" for="salary_max">Lương tối đa (đ/giờ) *</label>
              <input type="number" class="form-control" id="salary_max" name="salary_max" min="1000" step="500" value="<?= e($v('salary_max')) ?>" required></div>
            <div class="col-sm-5"><label class="form-label" for="slots">Cần tuyển *</label>
              <input type="number" class="form-control" id="slots" name="slots" min="1" max="999" value="<?= e($v('slots', 1)) ?>" required></div>
            <div class="col-sm-7"><label class="form-label" for="deadline">Hạn nộp</label>
              <input type="date" class="form-control" id="deadline" name="deadline" value="<?= e($v('deadline')) ?>" min="<?= date('Y-m-d') ?>"></div>
          </div>
          <div class="mb-3"><label class="form-label" for="description">Mô tả công việc *</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?= e($v('description')) ?></textarea></div>
          <div class="mb-3"><label class="form-label" for="requirements">Yêu cầu ứng viên</label>
            <textarea class="form-control" id="requirements" name="requirements" rows="3"><?= e($v('requirements')) ?></textarea></div>
          <div><label class="form-label" for="skills">Kỹ năng liên quan</label>
            <input class="form-control" id="skills" name="skills" value="<?= e($v('skills')) ?>" placeholder="VD: giao tiếp, excel, pha chế">
            <div class="form-text">Cách nhau bằng dấu phẩy. Kỹ năng giúp hệ thống gợi ý tin cho đúng ứng viên.</div></div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-soft p-4">
          <h5 class="mb-1">Lịch làm việc *</h5>
          <p class="section-sub small">Tick các ca cần nhân viên. Bấm tên ca để chọn cả hàng.</p>
          <?php $checked = $schedule; $readonly = false; require APP . '/views/partials/schedule_grid.php'; ?>
        </div>
      </div>
    </div>
    <?php if ($embedded): /* chỉ quản trị viên thấy: đổi trạng thái tin */ ?>
      <div class="card-soft p-4 mt-4">
        <h5 class="mb-3">Trạng thái tin</h5>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label" for="status">Trạng thái</label>
            <select class="form-select" id="status" name="status">
              <?php foreach (JOB_STATUS as $k => $label): ?>
                <option value="<?= $k ?>" <?= ($values['status'] ?? $job['status']) === $k ? 'selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?></select></div>
          <div class="col-md-8"><label class="form-label" for="reject_reason">Lý do từ chối (nếu bị từ chối)</label>
            <input class="form-control" id="reject_reason" name="reject_reason" maxlength="255" value="<?= e($values['reject_reason'] ?? $job['reject_reason'] ?? '') ?>"></div>
        </div>
        <div class="form-text mt-2">Quản trị viên sửa tin không làm tin quay lại "chờ duyệt"; trạng thái do bạn chọn ở đây.</div>
      </div>
    <?php endif; ?>
    <div class="mt-4 d-flex gap-2">
      <button class="btn btn-primary px-4"><?= $job ? 'Lưu thay đổi' : 'Gửi tin để duyệt' ?></button>
      <a href="<?= url($cancel) ?>" class="btn btn-light border">Hủy</a>
    </div>
  </form>
</div>
