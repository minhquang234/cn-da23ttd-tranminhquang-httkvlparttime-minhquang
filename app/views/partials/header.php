<header class="site-header">
  <nav class="navbar navbar-expand-xl">
    <div class="container">
      <a class="navbar-brand brand" href="<?= url('') ?>">
        <span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>
        <span>PartTime<span class="text-dark fw-semibold"> Trà Vinh</span></span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu">
        <i class="bi bi-list fs-2"></i>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto ms-xl-3 gap-xl-1">
          <li class="nav-item"><a class="nav-link <?= $active('/') ?>" href="<?= url('') ?>">Trang chủ</a></li>
          <li class="nav-item"><a class="nav-link <?= $active('/jobs') ?>" href="<?= url('jobs') ?>">Việc làm</a></li>
          <?php if ($user && $user['role'] === 'student'): ?>
            <li class="nav-item"><a class="nav-link <?= $active('/recommendations') ?>" href="<?= url('recommendations') ?>">Gợi ý cho bạn</a></li>
            <li class="nav-item"><a class="nav-link <?= $active('/my-applications') ?>" href="<?= url('my-applications') ?>">Đơn ứng tuyển</a></li>
            <li class="nav-item"><a class="nav-link <?= $active('/saved') ?>" href="<?= url('saved') ?>">Việc đã lưu</a></li>
          <?php elseif ($user && $user['role'] === 'employer'): ?>
            <li class="nav-item"><a class="nav-link <?= $active('/employer') ?>" href="<?= url('employer') ?>">Quản lý tin</a></li>
          <?php elseif ($user && $user['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link <?= $active('/admin') ?>" href="<?= url('admin') ?>">Quản trị</a></li>
          <?php endif; ?>
          <?php if ($user && in_array($user['role'], ['student', 'employer'], true)): $unread = Chat::unreadCount((int)$user['id']); ?>
            <li class="nav-item"><a class="nav-link <?= $active('/messages') ?>" href="<?= url('messages') ?>">Tin nhắn<?php if ($unread): ?> <span class="badge rounded-pill bg-danger"><?= $unread ?></span><?php endif; ?></a></li>
          <?php endif; ?>
        </ul>

        <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
          <?php if ($user): ?>
            <?php if ($user['role'] === 'employer'): ?>
              <a href="<?= url('employer/jobs/create') ?>" class="btn btn-accent btn-sm">Đăng tin</a>
            <?php endif; ?>
            <div class="dropdown">
              <button class="btn btn-light border d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar" style="width:30px;height:30px;font-size:.85rem;border-radius:50%"><?= e(initial($user['full_name'])) ?></span>
                <span class="d-none d-md-inline"><?= e($user['full_name']) ?></span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><span class="dropdown-item-text meta"><?= e($user['email']) ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <?php if ($user['role'] === 'student'): ?>
                  <li><a class="dropdown-item" href="<?= url('profile') ?>">Hồ sơ của tôi</a></li>
                <?php elseif ($user['role'] === 'employer'): ?>
                  <li><a class="dropdown-item" href="<?= url('employer/profile') ?>">Hồ sơ doanh nghiệp</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="<?= url('account') ?>">Tài khoản</a></li>
                <li>
                  <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?>
                    <button class="dropdown-item text-danger">Đăng xuất</button>
                  </form>
                </li>
              </ul>
            </div>
          <?php else: ?>
            <a href="<?= url('login') ?>" class="btn btn-outline-primary btn-sm px-3">Đăng nhập</a>
            <a href="<?= url('register') ?>" class="btn btn-primary btn-sm px-3">Đăng ký</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>
</header>
