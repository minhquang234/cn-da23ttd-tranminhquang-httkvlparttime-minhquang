<div class="page-head"><div class="container py-4">
  <h1 class="h3 mb-1">Hồ sơ của tôi</h1>
  <div class="section-sub">Hồ sơ đầy đủ giúp nhà tuyển dụng hiểu bạn hơn và là cơ sở để hệ thống gợi ý việc làm phù hợp.</div>
</div></div>
<div class="container py-4">
  <form method="post" action="<?= url('profile') ?>">
    <?= csrf_field() ?>
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card-soft p-4 h-100">
          <h5 class="mb-3">Thông tin học tập &amp; mong muốn</h5>
          <div class="mb-3"><label class="form-label" for="school">Trường</label>
            <input class="form-control" id="school" name="school" value="<?= e($profile['school']) ?>" maxlength="120"></div>
          <div class="mb-3"><label class="form-label" for="major">Ngành học</label>
            <input class="form-control" id="major" name="major" value="<?= e($profile['major']) ?>" maxlength="120"></div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label" for="area_id">Khu vực sinh sống</label>
              <select class="form-select" id="area_id" name="area_id">
                <option value="">– Chọn –</option>
                <?php foreach ($areas as $a): ?>
                  <option value="<?= (int)$a['id'] ?>" <?= (int)$profile['area_id'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="col-md-6"><label class="form-label" for="expected_salary">Lương mong muốn (đ/giờ)</label>
              <input type="number" class="form-control" id="expected_salary" name="expected_salary" min="0" max="1000000" step="1000"
                     value="<?= e($profile['expected_salary']) ?>" placeholder="VD: 25000"></div>
          </div>
          <div class="mb-3"><label class="form-label" for="skills">Kỹ năng</label>
            <input class="form-control" id="skills" name="skills" value="<?= e($skills) ?>" placeholder="VD: excel, giao tiếp, tiếng anh, pha chế">
            <div class="form-text">Nhập các kỹ năng, cách nhau bằng dấu phẩy (tối đa 15).</div></div>
          <div><label class="form-label" for="bio">Giới thiệu bản thân</label>
            <textarea class="form-control" id="bio" name="bio" rows="4" maxlength="1000"><?= e($profile['bio']) ?></textarea></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card-soft p-4 h-100">
          <h5 class="mb-1">Lịch rảnh trong tuần</h5>
          <p class="section-sub small">Tick vào những ca bạn có thể đi làm. Bấm vào tên ca để chọn cả hàng.</p>
          <?php $checked = $schedule; $readonly = false; require APP . '/views/partials/schedule_grid.php'; ?>
        </div>
      </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary px-4">Lưu hồ sơ</button></div>
  </form>
</div>
