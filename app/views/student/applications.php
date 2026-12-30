<?php $badge = ['pending' => 'warning text-dark', 'accepted' => 'success', 'rejected' => 'danger']; ?>
<div class="page-head"><div class="container py-4"><h1 class="h3 mb-0">Đơn ứng tuyển của tôi</h1></div></div>
<div class="container py-4">
  <?php if ($apps): ?>
    <div class="card-soft table-responsive">
      <table class="table mb-0">
        <thead><tr><th>Vị trí</th><th>Nhà tuyển dụng</th><th>Mức lương</th><th>Ngày nộp</th><th>Trạng thái</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($apps as $a): ?>
            <tr>
              <td><a class="fw-semibold" href="<?= url('jobs/' . (int)$a['job_id']) ?>"><?= e($a['title']) ?></a><div class="meta"><?= e($a['area_name']) ?></div></td>
              <td><?= e($a['company_name']) ?></td>
              <td class="salary"><?= e(salary_range((int)$a['salary_min'], (int)$a['salary_max'])) ?></td>
              <td><?= e(date('d/m/Y', strtotime($a['created_at']))) ?></td>
              <td><span class="badge bg-<?= $badge[$a['status']] ?>"><?= e(APP_STATUS[$a['status']]) ?></span></td>
              <td class="text-end">
                <?php if ($a['status'] === 'pending'): ?>
                  <form method="post" action="<?= url('applications/' . (int)$a['id'] . '/withdraw') ?>" data-confirm="Rút đơn ứng tuyển này?" class="m-0">
                    <?= csrf_field() ?><button class="btn btn-sm btn-light border">Rút đơn</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-send"></i><h5 class="mt-3">Bạn chưa ứng tuyển việc nào</h5>
      <a href="<?= url('jobs') ?>" class="btn btn-primary mt-2">Tìm việc ngay</a></div>
  <?php endif; ?>
</div>
