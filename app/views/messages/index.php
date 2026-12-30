<div class="page-head"><div class="container py-4">
  <h1 class="h3 mb-1">Tin nhắn</h1>
  <div class="section-sub">Trao đổi trực tiếp giữa người tìm việc và nhà tuyển dụng về từng tin tuyển dụng.</div>
</div></div>
<div class="container py-4">
  <?php if ($convs): ?>
    <div class="card-soft list-group list-group-flush overflow-hidden">
      <?php foreach ($convs as $c):
        $isStudent = $user['role'] === 'student';
        $peer = $isStudent ? $c['company_name'] : $c['student_name'];
        $mine = (int)$c['last_sender'] === (int)$user['id'];
        $pr = Presence::describe($isStudent ? $c['employer_seen'] : $c['student_seen']); ?>
        <a class="list-group-item list-group-item-action d-flex gap-3 align-items-center py-3" href="<?= url('messages/' . (int)$c['id']) ?>">
          <div class="avatar-wrap <?= $pr['online'] ? 'on' : '' ?>"><div class="avatar"><?= e(initial($peer)) ?></div></div>
          <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between gap-2">
              <span class="fw-semibold <?= $c['unread'] ? 'text-dark' : '' ?>"><?= e($peer) ?></span>
              <span class="meta text-nowrap"><?= e(time_ago($c['last_message_at'])) ?></span>
            </div>
            <div class="meta"><?= e($c['job_title']) ?></div>
            <div class="text-truncate <?= $c['unread'] ? 'fw-semibold text-dark' : 'section-sub' ?>">
              <?= $c['last_body'] === null ? 'Chưa có tin nhắn' : ($mine ? 'Bạn: ' : '') . e(excerpt($c['last_body'], 90)) ?>
            </div>
          </div>
          <?php if ($c['unread']): ?><span class="badge rounded-pill bg-danger"><?= (int)$c['unread'] ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card-soft empty"><i class="bi bi-chat-square-text"></i>
      <h5 class="mt-3">Bạn chưa có cuộc trò chuyện nào</h5>
      <p class="mb-3"><?= $user['role'] === 'student'
        ? 'Mở một tin tuyển dụng và bấm "Nhắn tin cho nhà tuyển dụng" để bắt đầu.'
        : 'Vào danh sách ứng viên của một tin và bấm "Nhắn tin" để liên hệ.' ?></p>
      <a href="<?= url($user['role'] === 'student' ? 'jobs' : 'employer') ?>" class="btn btn-primary"><?= $user['role'] === 'student' ? 'Xem việc làm' : 'Quản lý tin' ?></a></div>
  <?php endif; ?>
</div>
