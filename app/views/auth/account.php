<div class="page-head"><div class="container py-4"><h1 class="h3 mb-0">Tài khoản của tôi</h1></div></div>
<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-6">
      <form method="post" action="<?= url('account') ?>" class="card-soft p-4">
        <?= csrf_field() ?>
        <h5 class="mb-3">Thông tin cá nhân</h5>
        <div class="mb-3"><label class="form-label">Email (dùng để đăng nhập)</label>
          <input class="form-control" value="<?= e($user['email']) ?>" disabled></div>
        <div class="mb-3"><label class="form-label" for="full_name">Họ và tên</label>
          <input class="form-control" id="full_name" name="full_name" value="<?= e($user['full_name']) ?>" required maxlength="100"></div>
        <div class="mb-3"><label class="form-label" for="phone">Số điện thoại</label>
          <input class="form-control" id="phone" name="phone" value="<?= e($user['phone']) ?>"></div>
        <button class="btn btn-primary">Lưu thay đổi</button>
      </form>
    </div>
    <div class="col-lg-6">
      <form method="post" action="<?= url('account/password') ?>" class="card-soft p-4">
        <?= csrf_field() ?>
        <h5 class="mb-3">Đổi mật khẩu</h5>
        <div class="mb-3"><label class="form-label" for="old_password">Mật khẩu hiện tại</label>
          <input type="password" class="form-control" id="old_password" name="old_password" required></div>
        <div class="mb-3"><label class="form-label" for="new_password">Mật khẩu mới</label>
          <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required></div>
        <div class="mb-3"><label class="form-label" for="new_password2">Nhập lại mật khẩu mới</label>
          <input type="password" class="form-control" id="new_password2" name="new_password2" minlength="6" required></div>
        <button class="btn btn-outline-primary">Đổi mật khẩu</button>
      </form>
    </div>
  </div>
</div>
