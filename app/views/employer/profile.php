<div class="page-head"><div class="container py-4"><h1 class="h3 mb-0">Hồ sơ doanh nghiệp</h1></div></div>
<div class="container py-4">
  <form method="post" action="<?= url('employer/profile') ?>" class="card-soft p-4" style="max-width:720px">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="company_name">Tên cơ sở / doanh nghiệp *</label>
      <input class="form-control" id="company_name" name="company_name" value="<?= e($profile['company_name']) ?>" required maxlength="150"></div>
    <div class="row g-3 mb-3">
      <div class="col-md-8"><label class="form-label" for="address">Địa chỉ</label>
        <input class="form-control" id="address" name="address" value="<?= e($profile['address']) ?>" maxlength="255"></div>
      <div class="col-md-4"><label class="form-label" for="area_id">Khu vực</label>
        <select class="form-select" id="area_id" name="area_id"><option value="">– Chọn –</option>
          <?php foreach ($areas as $a): ?>
            <option value="<?= (int)$a['id'] ?>" <?= (int)$profile['area_id'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
          <?php endforeach; ?></select></div>
    </div>
    <div class="mb-3"><label class="form-label" for="website">Website / Fanpage</label>
      <input class="form-control" id="website" name="website" value="<?= e($profile['website']) ?>" placeholder="https://" maxlength="200"></div>
    <div class="mb-4"><label class="form-label" for="description">Giới thiệu</label>
      <textarea class="form-control" id="description" name="description" rows="5"><?= e($profile['description']) ?></textarea></div>
    <button class="btn btn-primary px-4">Lưu hồ sơ</button>
  </form>
</div>
