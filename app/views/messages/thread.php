<?php
$compName = $conv['company_name'];
$GAP = 300; // quá 5 phút thì tách nhóm tin nhắn
?>
<div class="container py-3" style="max-width: 860px">
  <div class="zc">
    <!-- Thanh đầu: người đang trò chuyện -->
    <div class="zc-head">
      <a href="<?= url('messages') ?>" class="zc-back" aria-label="Quay lại"><i class="bi bi-arrow-left"></i></a>
      <div class="zc-avatar-wrap <?= $presence['online'] ? 'on' : '' ?>" id="peer-avatar"><div class="zc-avatar lg"><?= e(initial($peer)) ?></div></div>
      <div class="min-w-0 flex-grow-1">
        <div class="zc-title text-truncate"><?= e($peer) ?>
          <span class="zc-role"><?= e($peerRole) ?></span></div>
        <div class="zc-presence <?= $presence['online'] ? 'on' : '' ?>" id="peer-status"><span class="pdot"></span><span class="zc-presence-text"><?= e($presence['text']) ?></span></div>
        <div class="zc-sub text-truncate">
          <?php if ($peerRole === 'Nhà tuyển dụng'): ?><?= e($compName) ?> · <?php endif; ?>
          
          <a href="<?= url('jobs/' . (int)$conv['job_id']) ?>"><?= e($conv['job_title']) ?></a>
        </div>
      </div>
    </div>

    <!-- Nội dung hội thoại -->
    <div class="zc-body" id="chat-body"
         data-poll="<?= url('messages/' . (int)$conv['id'] . '/poll') ?>" data-last="<?= (int)$lastId ?>">
      <?php if (!$msgs): ?>
        <div class="zc-empty" id="chat-empty"><i class="bi bi-chat-heart"></i><p>Hãy gửi lời chào đầu tiên tới <b><?= e($peer) ?></b>.</p></div>
      <?php endif; ?>
      <?php
      $prev = null; $open = false;
      foreach ($msgs as $i => $m):
          $ts   = strtotime($m['created_at']);
          $day  = date('Y-m-d', $ts);
          $mine = (int)$m['sender_id'] === $meId;
          $newDay = !$prev || $prev['day'] !== $day;
          $newGroup = $newDay || $prev['sender'] !== (int)$m['sender_id'] || ($ts - $prev['ts']) > $GAP;
          if ($newGroup && $open) { echo '</div></div>'; $open = false; }
          if ($newDay): ?>
            <div class="zc-day" data-day="<?= e($day) ?>"><span><?= e(chat_day_label($ts)) ?></span></div>
          <?php endif;
          if ($newGroup): $open = true; ?>
            <div class="zc-group <?= $mine ? 'mine' : 'theirs' ?>" data-sender="<?= (int)$m['sender_id'] ?>" data-ts="<?= $ts ?>" data-day="<?= e($day) ?>">
              <?php if (!$mine): ?><div class="zc-avatar"><?= e(initial($m['sender_name'])) ?></div><?php endif; ?>
              <div class="zc-stack">
                <div class="zc-name"><?= $mine ? 'Bạn' : e($m['sender_name']) ?></div>
          <?php endif; ?>
                <div class="zc-bubble" title="<?= e(date('H:i d/m/Y', $ts)) ?>"><?= e($m['body']) ?></div>
          <?php
          $next = $msgs[$i + 1] ?? null;
          $nextSame = $next && (int)$next['sender_id'] === (int)$m['sender_id']
              && date('Y-m-d', strtotime($next['created_at'])) === $day
              && (strtotime($next['created_at']) - $ts) <= $GAP;
          if (!$nextSame): ?>
                <div class="zc-time"><?= e(date('H:i', $ts)) ?></div>
          <?php endif;
          $prev = ['sender' => (int)$m['sender_id'], 'ts' => $ts, 'day' => $day];
      endforeach;
      if ($open) echo '</div></div>'; ?>
    </div>

    <!-- Ô nhập tin nhắn -->
    <form method="post" action="<?= url('messages/' . (int)$conv['id']) ?>" class="zc-form" id="chat-form">
      <?= csrf_field() ?>
      <textarea name="body" rows="1" maxlength="1000" placeholder="Nhập tin nhắn tới <?= e($peer) ?>…"
                title="Enter để gửi, Shift+Enter để xuống dòng" required></textarea>
      <button class="zc-send" aria-label="Gửi"><i class="bi bi-send-fill"></i></button>
    </form>
  </div>
</div>
