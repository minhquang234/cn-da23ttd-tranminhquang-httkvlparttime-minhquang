<?php $badge = ['pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger', 'closed' => 'secondary']; ?>
<div class="page-head"><div class="container py-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div><h1 class="h3 mb-1">Quản lý tin tuyển dụng</h1><div class="section-sub"><?= e($profile['company_name']) ?></div></div>
  <a href="<?= url('employer/jobs/create') ?>" class="btn btn-accent">Đăng tin mới</a>
</div></div>
<div class="container py-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><div class="meta">Tổng số tin</div><div class="num"><?= count($jobs) ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="meta">Đang tuyển</div><div class="num"><?= (int)$approved ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="meta">Chờ duyệt</div><div class="num"><?= (int)$pending ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="meta">Lượt ứng tuyển</div><div class="num"><?= (int)$applicants ?></div></div></div>
  </div>

  <?php if ($jobs): ?>
    <div class="card-soft table-responsive">
      <table class="table mb-0">
        <thead><tr><th>Tin tuyển dụng</th><th>Lương</th><th>Hạn nộp</th><th>Ứng viên</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
          <?php foreach ($jobs as $j): $id = (int)$j['id']; ?>
            <tr>
              <td style="min-width:220px">
                <a class="fw-semibold" href="<?= url("jobs/$id") ?>"><?= e($j['title']) ?></a>
                <div class="meta"><?= e($j['category_name']) ?> · <?= e($j['area_name']) ?></div>
                <?php if ($j['status'] === 'rejected' && $j['reject_reason']): ?>
                  <div class="small text-danger mt-1"><i class="bi bi-exclamation-circle"></i> <?= e($j['reject_reason']) ?></div>
                <?php endif; ?>
              </td>
              <td class="salary text-nowrap"><?= e(salary_range((int)$j['salary_min'], (int)$j['salary_max'])) ?></td>
              <td><?= $j['deadline'] ? e(date_vn($j['deadline'])) : '–' ?></td>
              <td><a href="<?= url("employer/jobs/$id/applicants") ?>" class="btn btn-sm btn-light border"><i class="bi bi-people"></i> <?= (int)$j['applicants'] ?></a></td>
              <td><span class="badge bg-<?= $badge[$j['status']] ?>"><?= e(JOB_STATUS[$j['status']]) ?></span></td>
              <td class="text-end text-nowrap">
                <a href="<?= url("employer/jobs/$id/edit") ?>" class="btn btn-sm btn-light border" title="Sửa"><i class="bi bi-pencil"></i></a>
                <?php if ($j['status'] === 'approved'): ?>
                  <form method="post" action="<?= url("employer/jobs/$id/close") ?>" class="d-inline" data-confirm="Đóng tin này? Tin sẽ không còn hiển thị công khai.">
                    <?= csrf_field() ?><button class="btn btn-sm btn-light border" title="Đóng tin"><i class="bi bi-lock"></i></button></form>
                <?php elseif ($j['status'] === 'closed'): ?>
                  <form method="post" action="<?= url("employer/jobs/$id/reopen") ?>" class="d-inline">
                    <?= csrf_field() ?><button class="btn btn-sm btn-light border" title="Mở lại"><i class="bi bi-unlock"></i></button></form>
                <?php endif; ?>
                <form method="post" action="<?= url("employer/jobs/$id/delete") ?>" class="d-inline" data-confirm="Xóa vĩnh viễn tin này và toàn bộ đơn ứng tuyển của nó?">
                  <?= csrf_field() ?><button class="btn btn-sm btn-light border text-danger" title="Xóa"><i class="bi bi-trash"></i></button></form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-clipboard-plus"></i><h5 class="mt-3">Bạn chưa đăng tin nào</h5>
      <p>Đăng tin đầu tiên để tiếp cận ứng viên trong khu vực.</p>
      <a href="<?= url('employer/jobs/create') ?>" class="btn btn-primary">Đăng tin tuyển dụng</a></div>
  <?php endif; ?>
</div>
