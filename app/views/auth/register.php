<div class="container">
  <div class="card-soft p-4 p-md-5 auth-card w-100" style="max-width:560px">
    <h1 class="h3 mb-1">Tạo tài khoản</h1>
    <p class="section-sub"></p>
    <form method="post" action="<?= url('register') ?>">
      <?= csrf_field() ?>
      <div class="role-switch btn-group w-100 mb-4" role="group" aria-label="Vai trò">
        <input type="radio" class="btn-check" name="role" id="r-student" value="student" <?= $role === 'student' ? 'checked' : '' ?>>
        <label class="btn btn-outline-primary" for="r-student">Tôi cần tìm việc</label>
        <input type="radio" class="btn-check" name="role" id="r-employer" value="employer" <?= $role === 'employer' ? 'checked' : '' ?>>
        <label class="btn btn-outline-primary" for="r-employer">Nhà tuyển dụng</label>
      </div>

      <div class="mb-3 d-none" id="company-group">
        <label class="form-label" for="company_name">Tên cơ sở / doanh nghiệp</label>
        <input type="text" id="company_name" name="company_name" class="form-control" value="<?= e(old('company_name')) ?>" maxlength="150">
      </div>
      <div class="mb-3">
        <label class="form-label" for="full_name">Họ và tên</label>
        <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e(old('full_name')) ?>" required maxlength="100">
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-7">
          <label class="form-label" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required>
        </div>
        <div class="col-md-5">
          <label class="form-label" for="phone">Số điện thoại</label>
          <input type="tel" id="phone" name="phone" class="form-control" value="<?= e(old('phone')) ?>" placeholder="09xxxxxxxx">
        </div>
      </div>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label" for="password">Mật khẩu</label>
          <input type="password" id="password" name="password" class="form-control" minlength="6" required>
          <div class="form-text">Ít nhất 6 ký tự.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="password2">Nhập lại mật khẩu</label>
          <input type="password" id="password2" name="password2" class="form-control" minlength="6" required>
        </div>
      </div>
      <button class="btn btn-primary w-100 py-2">Đăng ký</button>
    </form>
    <p class="text-center mt-4 mb-0 section-sub">Đã có tài khoản? <a href="<?= url('login') ?>">Đăng nhập</a></p>
  </div>
</div>
