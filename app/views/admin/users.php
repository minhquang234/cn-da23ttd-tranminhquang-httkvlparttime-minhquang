<?php $roles = ['student' => 'Người tìm việc', 'employer' => 'Nhà tuyển dụng', 'admin' => 'Quản trị']; ?>
<h1 class="h3 mb-3">Quản lý người dùng</h1>
<ul class="nav nav-pills mb-3 gap-1">
  <li class="nav-item"><a class="nav-link <?= $role === '' ? 'active' : 'bg-white border' ?>" href="<?= url('admin/users') ?>">Tất cả</a></li>
  <?php foreach ($roles as $k => $label): ?>
    <li class="nav-item"><a class="nav-link <?= $role === $k ? 'active' : 'bg-white border' ?>" href="<?= url('admin/users?role=' . $k) ?>"><?= e($label) ?></a></li>
  <?php endforeach; ?>
</ul>
<div class="card-soft table-responsive">
  <table class="table mb-0">
    <thead><tr><th>Người dùng</th><th>Vai trò</th><th>Liên hệ</th><th>Ngày tạo</th><th>Trạng thái</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><b><?= e($u['full_name']) ?></b><?php if ($u['company_name']): ?><div class="meta"><?= e($u['company_name']) ?></div><?php endif; ?></td>
          <td><span class="chip"><?= e($roles[$u['role']]) ?></span></td>
          <td><?= e($u['email']) ?><div class="meta"><?= e($u['phone']) ?></div></td>
          <td><?= e(date_vn($u['created_at'])) ?></td>
          <td>
            <?php if ($u['status'] === 'locked'): ?><span class="badge bg-danger">Đã khóa</span>
            <?php else: $pr = Presence::describe($u['last_seen_at'] ?? null); ?>
              <span class="presence <?= $pr['online'] ? 'on' : '' ?>"><span class="pdot"></span><?= e($pr['text']) ?></span>
            <?php endif; ?>
          </td>
          <td class="text-end text-nowrap">
            <a href="<?= url('admin/users/' . (int)$u['id'] . '/edit') ?>" class="btn btn-sm btn-light border" title="Sửa"><i class="bi bi-pencil"></i> Sửa</a>
            <?php if ($u['role'] !== 'admin'): ?>
              <form method="post" action="<?= url('admin/users/' . (int)$u['id'] . '/delete') ?>" class="d-inline"
                    data-confirm="Xóa người dùng này cùng toàn bộ tin, đơn ứng tuyển và tin nhắn liên quan? Không thể hoàn tác.">
                <?= csrf_field() ?><button class="btn btn-sm btn-light border text-danger" title="Xóa"><i class="bi bi-trash"></i></button>
              </form>
              <form method="post" action="<?= url('admin/users/' . (int)$u['id'] . '/toggle') ?>" class="d-inline"
                    data-confirm="<?= $u['status'] === 'active' ? 'Khóa tài khoản này?' : 'Mở khóa tài khoản này?' ?>">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-light border"><?= $u['status'] === 'active' ? '<i class="bi bi-lock"></i> Khóa' : '<i class="bi bi-unlock"></i> Mở khóa' ?></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
