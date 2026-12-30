<?php $roles = ['student' => 'Người tìm việc', 'employer' => 'Nhà tuyển dụng', 'admin' => 'Quản trị viên']; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Sửa người dùng #<?= (int)$target['id'] ?></h1>
  <span class="chip"><?= e($roles[$target['role']]) ?></span>
</div>

<?php if ($errors): ?>
  <div class="alert alert-danger"><b>Vui lòng kiểm tra lại:</b><ul class="mb-0">
    <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" action="<?= url('admin/users/' . (int)$target['id'] . '/update') ?>" class="card-soft p-4" style="max-width:720px">
  <?= csrf_field() ?>
  <?php if ($company !== null): ?>
    <div class="mb-3"><label class="form-label" for="company_name">Tên cơ sở / doanh nghiệp</label>
      <input class="form-control" id="company_name" name="company_name" value="<?= e($company) ?>" maxlength="150" required></div>
  <?php endif; ?>
  <div class="mb-3"><label class="form-label" for="full_name">Họ và tên</label>
    <input class="form-control" id="full_name" name="full_name" value="<?= e($values['full_name']) ?>" maxlength="100" required></div>
  <div class="row g-3 mb-3">
    <div class="col-md-7"><label class="form-label" for="email">Email đăng nhập</label>
      <input type="email" class="form-control" id="email" name="email" value="<?= e($values['email']) ?>" required></div>
    <div class="col-md-5"><label class="form-label" for="phone">Số điện thoại</label>
      <input class="form-control" id="phone" name="phone" value="<?= e($values['phone']) ?>"></div>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-md-5"><label class="form-label" for="status">Trạng thái tài khoản</label>
      <select class="form-select" id="status" name="status" <?= $target['role'] === 'admin' ? 'disabled' : '' ?>>
        <option value="active" <?= $values['status'] === 'active' ? 'selected' : '' ?>>Bình thường</option>
        <option value="locked" <?= $values['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
      </select></div>
    <div class="col-md-7"><label class="form-label" for="new_password">Đặt lại mật khẩu (tùy chọn)</label>
      <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" autocomplete="new-password" placeholder="Để trống nếu không đổi">
      <div class="form-text">Ít nhất 6 ký tự. Hãy báo mật khẩu mới cho người dùng.</div></div>
  </div>
  <div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary px-4">Lưu thay đổi</button>
    <a href="<?= url('admin/users') ?>" class="btn btn-light border">Hủy</a>
  </div>
</form>
