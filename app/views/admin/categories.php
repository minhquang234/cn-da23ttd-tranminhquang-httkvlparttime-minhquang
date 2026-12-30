<h1 class="h3 mb-3">Quản lý ngành nghề</h1>
<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" action="<?= url('admin/categories') ?>" class="card-soft p-4">
      <?= csrf_field() ?>
      <h5 class="mb-3">Thêm ngành nghề</h5>
      <input class="form-control mb-3" name="name" placeholder="Tên ngành nghề" maxlength="60" required>
      <button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Thêm</button>
    </form>
  </div>
  <div class="col-lg-8">
    <div class="card-soft table-responsive">
      <table class="table mb-0">
        <thead><tr><th>Ngành nghề </th><th>Tin đang tuyển</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
            <tr><td>
                <form method="post" action="<?= url('admin/categories/' . (int)$c['id'] . '/update') ?>" class="m-0 d-flex gap-2">
                  <?= csrf_field() ?>
                  <input class="form-control form-control-sm" name="name" value="<?= e($c['name']) ?>" maxlength="60" required aria-label="Tên ngành nghề">
                  <button class="btn btn-sm btn-light border" title="Lưu tên mới"><i class="bi bi-check-lg"></i></button>
                </form></td><td><?= (int)$c['job_count'] ?></td>
              <td class="text-end"><form method="post" action="<?= url('admin/categories/' . (int)$c['id'] . '/delete') ?>" class="m-0" data-confirm="Xóa ngành nghề này?">
                <?= csrf_field() ?><button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
