<?php
$tabs = ['' => 'All', 'overdue' => 'Overdue', 'due-soon' => 'Due soon', 'upcoming' => 'Upcoming', 'completed' => 'Completed'];
$totalCount = array_sum($counts);
$tabUrl = fn(string $s): string => url('/reminders' . ($s !== '' || $carId ? '?' . http_build_query(array_filter(['status' => $s, 'vehicle' => $carId ?: null])) : ''));
?>
<?php if (!$vehicles): ?>
  <div class="card empty-state">
    <span class="empty-icon"><?= icon('car', 40) ?></span>
    <h2>Add a vehicle first</h2>
    <p class="muted">Reminders belong to a vehicle. Add one, then set its maintenance reminders.</p>
    <a class="btn btn-primary" href="<?= e(url('/vehicles/create')) ?>"><?= icon('plus', 18) ?> Add vehicle</a>
  </div>
<?php else: ?>
  <div class="page-head">
    <form method="get" action="<?= e(url('/reminders')) ?>" class="filter-bar">
      <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
      <label for="vehicle" class="sr-only">Vehicle</label>
      <select id="vehicle" name="vehicle">
        <option value="">All vehicles</option>
        <?php foreach ($vehicles as $v): ?>
          <option value="<?= e($v['id']) ?>" <?= $carId === (int) $v['id'] ? 'selected' : '' ?>><?= e($v['brand'] . ' ' . $v['model'] . ' · ' . $v['registration_number']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-light">Filter</button>
    </form>
    <a class="btn btn-primary" href="<?= e(url('/reminders/create' . ($carId ? '?vehicle=' . $carId : ''))) ?>"><?= icon('plus', 18) ?> Add reminder</a>
  </div>

  <nav class="tabs" aria-label="Filter by status">
    <?php foreach ($tabs as $key => $label): ?>
      <a href="<?= e($tabUrl($key)) ?>" class="tab <?= $status === $key ? 'active' : '' ?>">
        <?= e($label) ?> <span class="tab-count"><?= $key === '' ? $totalCount : (int) $counts[$key] ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <?php if (!$items): ?>
    <div class="card empty-state">
      <span class="empty-icon"><?= icon('bell', 40) ?></span>
      <h2><?= $status || $carId ? 'No reminders match this filter' : 'No reminders yet' ?></h2>
      <p class="muted">Set reminders for oil changes, tyres, battery and brake checks so nothing is missed.</p>
      <a class="btn btn-primary" href="<?= e(url('/reminders/create' . ($carId ? '?vehicle=' . $carId : ''))) ?>"><?= icon('plus', 18) ?> Add reminder</a>
    </div>
  <?php else: ?>
    <div class="card card-flush"><div class="table-wrap"><table>
      <thead><tr><th>Category</th><th>Vehicle</th><th>Due date</th><th>Status</th><th class="r">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($items as $r): [$key, $label] = reminder_status($r['due_date'], (bool) $r['is_completed']); ?>
        <tr>
          <td><span class="type-badge"><?= e($r['type_name']) ?></span>
              <?php if ($r['notes']): ?><div class="muted small note-line" title="<?= e($r['notes']) ?>"><?= e($r['notes']) ?></div><?php endif; ?></td>
          <td><a class="row-title" href="<?= e(url('/vehicles/' . $r['car_id'])) ?>"><?= e($r['brand'] . ' ' . $r['model']) ?></a>
              <div class="muted small"><?= e($r['registration_number']) ?></div></td>
          <td class="nowrap"><?= e(date('j M Y', strtotime($r['due_date']))) ?>
              <?php if (!$r['is_completed']): ?><div class="muted small"><?= e(reminder_due_text($r['due_date'], false)) ?></div><?php endif; ?></td>
          <td><span class="badge badge-<?= e($key) ?>"><?= e($label) ?></span></td>
          <td class="r nowrap">
            <?php require APP_PATH . '/views/partials/reminder_actions.php'; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  <?php endif; ?>
<?php endif; ?>
