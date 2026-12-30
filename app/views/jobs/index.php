<div class="page-head">
  <div class="container py-4">
    <h1 class="h3 mb-1">Tìm việc làm part-time</h1>
    <div class="section-sub">Tìm thấy <b class="text-dark"><?= (int)$total ?></b> việc làm phù hợp</div>
  </div>
</div>

<div class="container py-4">
  <div class="row g-4">
    <!-- Bộ lọc -->
    <aside class="col-lg-3">
      <form method="get" action="<?= url('jobs') ?>" class="card-soft p-3 filter-panel">
        <div class="mb-3">
          <label class="form-label fw-semibold" for="q">Từ khóa</label>
          <input type="text" id="q" name="q" class="form-control" value="<?= e($filters['q']) ?>" placeholder="Vị trí, kỹ năng, tên quán…">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="category">Ngành nghề</label>
          <select id="category" name="category" class="form-select">
            <option value="">Tất cả</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= (int)$filters['category'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="area">Khu vực</label>
          <select id="area" name="area" class="form-select">
            <option value="">Tất cả</option>
            <?php foreach ($areas as $a): ?>
              <option value="<?= (int)$a['id'] ?>" <?= (int)$filters['area'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="salary">Lương theo giờ từ</label>
          <select id="salary" name="salary" class="form-select">
            <option value="">Không giới hạn</option>
            <?php foreach ([20000, 25000, 30000, 40000, 50000] as $s): ?>
              <option value="<?= $s ?>" <?= (int)$filters['salary'] === $s ? 'selected' : '' ?>><?= e(money($s)) ?>/giờ trở lên</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <div class="form-label fw-semibold">Ca làm việc</div>
          <div class="d-flex flex-wrap gap-2" role="group" aria-label="Ca làm việc">
            <?php foreach (SHIFTS as $k => $label): ?>
              <input type="checkbox" class="btn-check" id="shift-<?= $k ?>" name="shift[]" value="<?= $k ?>" <?= in_array($k, $filters['shift'], true) ? 'checked' : '' ?>>
              <label class="btn btn-outline-primary btn-sm px-3" for="shift-<?= $k ?>"><?= e($label) ?></label>
            <?php endforeach; ?>
          </div>
          <div class="form-text">Chọn một hoặc nhiều ca, ví dụ sáng + tối. Không chọn = tất cả các ca.</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="sort">Sắp xếp</label>
          <select id="sort" name="sort" class="form-select">
            <option value="new" <?= $filters['sort'] === 'new' ? 'selected' : '' ?>>Mới nhất</option>
            <option value="salary" <?= $filters['sort'] === 'salary' ? 'selected' : '' ?>>Lương cao nhất</option>
          </select>
        </div>
        <div class="d-grid gap-2">
          <button class="btn btn-primary">Áp dụng bộ lọc</button>
          <a href="<?= url('jobs') ?>" class="btn btn-light border">Xóa bộ lọc</a>
        </div>
      </form>
    </aside>

    <!-- Kết quả -->
    <section class="col-lg-9">
      <?php if ($jobs): ?>
        <div class="row g-3">
          <?php foreach ($jobs as $job): ?>
            <div class="col-md-6"><?php require APP . '/views/partials/job_card.php'; ?></div>
          <?php endforeach; ?>
        </div>

        <?php if ($pages > 1): ?>
          <nav class="mt-4" aria-label="Phân trang">
            <ul class="pagination justify-content-center flex-wrap">
              <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(page_url($page - 1)) ?>">«</a></li>
              <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e(page_url($i)) ?>"><?= $i ?></a></li>
              <?php endfor; ?>
              <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(page_url($page + 1)) ?>">»</a></li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php else: ?>
        <div class="card-soft empty">
          <i class="bi bi-search"></i>
          <h5 class="mt-3">Không tìm thấy việc làm phù hợp</h5>
          <p>Hãy thử bỏ bớt bộ lọc hoặc đổi từ khóa khác.</p>
          <a href="<?= url('jobs') ?>" class="btn btn-outline-primary">Xóa bộ lọc</a>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>
