<div class="container">
  <div class="card-soft p-4 p-md-5 auth-card w-100">
    <h1 class="h3 mb-1">Đăng nhập</h1>
    <p class="section-sub">Chào mừng bạn đến với PartTime Trà Vinh.</p>
    <form method="post" action="<?= url('login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100 py-2">Đăng nhập</button>
    </form>
    <p class="text-center mt-4 mb-0 section-sub">Chưa có tài khoản? <a href="<?= url('register') ?>">Đăng ký ngay</a></p>
    <hr>
    
  </div>
</div>
