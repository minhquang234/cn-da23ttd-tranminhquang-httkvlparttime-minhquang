<?php $p = request_path(); $on = fn($s) => strpos($p, $s) === 0 && ($s !== '/admin' || $p === '/admin') ? 'active' : ''; ?>
<div class="page-head">
  <div class="container py-3">
    <ul class="nav admin-nav gap-1 flex-wrap">
      <li class="nav-item"><a class="nav-link <?= $on('/admin') ?>" href="<?= url('admin') ?>"><i class="bi bi-speedometer2 me-1"></i>Tổng quan</a></li>
      <li class="nav-item"><a class="nav-link <?= $on('/admin/jobs') ?>" href="<?= url('admin/jobs') ?>"><i class="bi bi-patch-check me-1"></i>Kiểm duyệt tin</a></li>
      <li class="nav-item"><a class="nav-link <?= $on('/admin/users') ?>" href="<?= url('admin/users') ?>"><i class="bi bi-people me-1"></i>Người dùng</a></li>
      <li class="nav-item"><a class="nav-link <?= $on('/admin/categories') ?>" href="<?= url('admin/categories') ?>"><i class="bi bi-tags me-1"></i>Ngành nghề</a></li>
    </ul>
  </div>
</div>
<div class="container py-4">
