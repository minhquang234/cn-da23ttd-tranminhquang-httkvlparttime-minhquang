<?php
/**
 * Bảng lịch 7 ngày x 3 ca.
 * Biến cần có: $checked (mảng khóa "2-sang"), $readonly (bool, mặc định false).
 */
$readonly = $readonly ?? false;
?>
<table class="schedule <?= $readonly ? 'readonly' : '' ?>">
  <thead>
    <tr>
      <th></th>
      <?php foreach (DAYS as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach (SHIFTS as $shiftKey => $shiftLabel): ?>
      <tr>
        <th class="row-h" <?= $readonly ? '' : 'title="Bấm để chọn cả hàng"' ?>><?= e($shiftLabel) ?></th>
        <?php foreach (DAYS as $d => $dayLabel): $key = "$d-$shiftKey"; $on = in_array($key, $checked, true); ?>
          <td>
            <?php if ($readonly): ?>
              <div class="<?= $on ? 'cell-on' : 'cell-off' ?>"><i class="bi bi-check-lg"></i></div>
            <?php else: ?>
              <label>
                <input type="checkbox" name="schedule[]" value="<?= $key ?>" <?= $on ? 'checked' : '' ?>>
                <span><i class="bi bi-check-lg"></i></span>
              </label>
            <?php endif; ?>
          </td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
