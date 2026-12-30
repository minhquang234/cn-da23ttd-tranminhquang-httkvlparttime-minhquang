<?php $badge = ['pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger', 'closed' => 'secondary']; ?>
<h1 class="h3 mb-3">Kiểm duyệt tin tuyển dụng</h1>
<ul class="nav nav-pills mb-3 gap-1">
  <?php foreach (JOB_STATUS as $k => $label): ?>
    <li class="nav-item"><a class="nav-link <?= $status === $k ? 'active' : 'bg-white border' ?>" href="<?= url('admin/jobs?status=' . $k) ?>"><?= e($label) ?></a></li>
  <?php endforeach; ?>
</ul>

<?php if ($jobs): ?>
  <div class="card-soft table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Tin</th><th>Nhà tuyển dụng</th><th>Lương</th><th>Đăng lúc</th><th class="text-end">Thao tác</th></tr></thead>
      <tbody>
        <?php foreach ($jobs as $j): $id = (int)$j['id']; ?>
          <tr>
            <td style="min-width:220px"><a class="fw-semibold" href="<?= url("jobs/$id") ?>" target="_blank"><?= e($j['title']) ?></a>
              <div class="meta"><?= e($j['category_name']) ?> · <?= e($j['area_name']) ?></div>
              <div class="meta"><?= e(excerpt($j['description'], 90)) ?></div></td>
            <td><?= e($j['company_name']) ?></td>
            <td class="salary text-nowrap"><?= e(salary_range((int)$j['salary_min'], (int)$j['salary_max'])) ?></td>
            <td class="text-nowrap"><?= e(time_ago($j['created_at'])) ?></td>
            <td class="text-end">
              <?php if ($j['status'] === 'pending'): ?>
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                  <a href="<?= url("admin/jobs/$id/edit") ?>" class="btn btn-sm btn-light border" title="Sửa"><i class="bi bi-pencil"></i></a>
                  <form method="post" action="<?= url("admin/jobs/$id/approve") ?>" class="m-0"><?= csrf_field() ?>
                    <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Duyệt</button></form>
                  <form method="post" action="<?= url("admin/jobs/$id/reject") ?>" class="m-0 d-flex gap-1"><?= csrf_field() ?>
                    <input name="reason" class="form-control form-control-sm" style="width:170px" placeholder="Lý do từ chối" maxlength="255" required>
                    <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-x-lg"></i></button></form>
                </div>
              <?php else: ?>
                <span class="badge bg-<?= $badge[$j['status']] ?> me-2"><?= e(JOB_STATUS[$j['status']]) ?></span>
                <a href="<?= url("admin/jobs/$id/edit") ?>" class="btn btn-sm btn-light border" title="Sửa"><i class="bi bi-pencil"></i></a>
                <form method="post" action="<?= url("admin/jobs/$id/delete") ?>" class="d-inline" data-confirm="Xóa vĩnh viễn tin này?"><?= csrf_field() ?>
                  <input type="hidden" name="back" value="<?= e($status) ?>">
                  <button class="btn btn-sm btn-light border text-danger" title="Xóa"><i class="bi bi-trash"></i></button></form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="card-soft empty"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">Không có tin nào ở trạng thái này.</p></div>
<?php endif; ?>
