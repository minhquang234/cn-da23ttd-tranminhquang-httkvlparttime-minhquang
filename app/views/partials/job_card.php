<?php
/** Thẻ tóm tắt 1 tin tuyển dụng. Cần: $job; tùy chọn: $skillMap, $shiftMap, $savedIds, $user. */
$jid     = (int)$job['id'];
$skills  = ($skillMap ?? [])[$jid] ?? [];
$shifts  = ($shiftMap ?? [])[$jid] ?? [];
$isSaved = in_array($jid, $savedIds ?? [], true);
?>
<article class="job-card">
  <div class="d-flex gap-3">
    <div class="avatar"><?= e(initial($job['company_name'])) ?></div>
    <div class="flex-grow-1 min-w-0">
      <div class="d-flex justify-content-between align-items-start gap-2">
        <a class="title stretched-link" href="<?= url('jobs/' . $jid) ?>"><?= e($job['title']) ?></a>
        <?php if (!empty($user) && $user['role'] === 'student'): ?>
          <form method="post" action="<?= url("jobs/$jid/save") ?>" class="m-0">
            <?= csrf_field() ?>
            <button class="save-btn <?= $isSaved ? 'on' : '' ?>" title="<?= $isSaved ? 'Bỏ lưu' : 'Lưu việc này' ?>">
              <i class="bi bi-bookmark<?= $isSaved ? '-fill' : '' ?>"></i>
            </button>
          </form>
        <?php endif; ?>
      </div>
      <div class="meta mb-2"><?= e($job['company_name']) ?></div>
      <div class="salary mb-2"><?= e(salary_range((int)$job['salary_min'], (int)$job['salary_max'])) ?></div>
      <div class="d-flex flex-wrap gap-1 mb-2">
        <span class="chip chip-gray"><?= e($job['area_name']) ?></span>
        <?php if ($shifts): ?><span class="chip chip-amber"><?= e(shift_labels($shifts)) ?></span><?php endif; ?>
        <?php foreach (array_slice($skills, 0, 3) as $s): ?><span class="chip"><?= e($s) ?></span><?php endforeach; ?>
      </div>
      <?php if (!empty($job['match'])): $sc = $job['match']['score']; ?>
        <div class="match-box mb-2">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="match-badge <?= $sc >= 60 ? 'high' : ($sc >= 40 ? 'mid' : 'low') ?>"><?= $sc ?>% phù hợp</span>
            <span class="meta"><?= $sc >= 60 ? 'Rất phù hợp' : ($sc >= 40 ? 'Phù hợp' : 'Có thể thử') ?></span>
          </div>
          <ul class="match-why"><?php foreach ($job['match']['why'] as $w): ?><li><i class="bi bi-check2"></i> <?= e($w) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>
      <div class="meta"><?= e(time_ago($job['created_at'])) ?> · <?= e($job['category_name']) ?></div>
    </div>
  </div>
</article>
