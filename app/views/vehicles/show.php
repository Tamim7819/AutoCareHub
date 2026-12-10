<div class="page-head">
  <a class="back-link" href="<?= e(url('/vehicles')) ?>">‹ All vehicles</a>
  <div class="head-actions">
    <a class="btn btn-light" href="<?= e(url('/vehicles/' . $vehicle['id'] . '/edit')) ?>"><?= icon('edit', 18) ?> Edit</a>
    <form method="post" action="<?= e(url('/vehicles/' . $vehicle['id'] . '/delete')) ?>" class="inline-form"
          data-confirm="Delete <?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?>? Its service records and reminders will be deleted too.">
      <?= Csrf::field() ?>
      <button type="submit" class="btn btn-danger"><?= icon('trash', 18) ?> Delete</button>
    </form>
  </div>
</div>

<div class="card card-flush">
  <div class="banner <?= e(scene_class((int) $vehicle['id'])) ?>">
    <div class="banner-info">
      <span class="chip"><?= e($vehicle['vehicle_type']) ?> · <?= e($vehicle['manufacturing_year']) ?></span>
      <h2 class="vehicle-name"><?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?></h2>
      <span class="plate plate-lg"><?= e($vehicle['registration_number']) ?></span>
    </div>
    <img class="car-img" src="<?= e(vehicle_image($vehicle['vehicle_type'], (int) $vehicle['id'])) ?>" alt="Illustration of <?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?>" width="480" height="230">
  </div>
  <div class="banner-body">
  <dl class="info-grid">
    <div><dt>Current mileage</dt><dd><?= e(number_format((int) $vehicle['current_mileage'])) ?> km</dd></div>
    <div><dt>Vehicle type</dt><dd><?= e($vehicle['vehicle_type']) ?></dd></div>
    <div><dt>Manufacturing year</dt><dd><?= e($vehicle['manufacturing_year']) ?></dd></div>
    <div><dt>Added on</dt><dd><?= e(date('j M Y', strtotime($vehicle['created_at']))) ?></dd></div>
  </dl>
  </div>
</div>

<div class="stat-grid">
  <div class="stat-card"><span class="stat-label">Services logged</span><span class="stat-num"><?= e($stats['service_count']) ?></span></div>
  <div class="stat-card"><span class="stat-label">Total spent</span><span class="stat-num"><?= e(money($stats['total_cost'])) ?></span></div>
</div>
<div class="card card-flush">
  <div class="section-head">
    <h2>Maintenance reminders</h2>
    <a class="btn btn-primary btn-sm" href="<?= e(url('/reminders/create?vehicle=' . $vehicle['id'])) ?>"><?= icon('plus', 16) ?> Add reminder</a>
  </div>
  <?php if (!$reminders): ?>
    <p class="muted section-empty">No reminders for this vehicle yet.</p>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Category</th><th>Due date</th><th>Status</th><th class="r">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($reminders as $r): [$key, $label] = reminder_status($r['due_date'], (bool) $r['is_completed']); $from = 'vehicle'; ?>
        <tr>
          <td><span class="type-badge"><?= e($r['type_name']) ?></span>
              <?php if ($r['notes']): ?><div class="muted small note-line" title="<?= e($r['notes']) ?>"><?= e($r['notes']) ?></div><?php endif; ?></td>
          <td class="nowrap"><?= e(date('j M Y', strtotime($r['due_date']))) ?>
              <?php if (!$r['is_completed']): ?><div class="muted small"><?= e(reminder_due_text($r['due_date'], false)) ?></div><?php endif; ?></td>
          <td><span class="badge badge-<?= e($key) ?>"><?= e($label) ?></span></td>
          <td class="r nowrap"><?php require APP_PATH . '/views/partials/reminder_actions.php'; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<div class="card card-flush">
  <div class="section-head">
    <h2>Service history</h2>
    <a class="btn btn-primary btn-sm" href="<?= e(url('/services/create?vehicle=' . $vehicle['id'])) ?>"><?= icon('plus', 16) ?> Add service record</a>
  </div>
  <?php if (!$services): ?>
    <p class="muted section-empty">No service records for this vehicle yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Service</th><th class="r">Mileage</th><th class="r">Cost</th><th class="r">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($services as $r): ?>
          <tr>
            <td class="nowrap"><?= e(date('j M Y', strtotime($r['service_date']))) ?></td>
            <td><span class="type-badge"><?= e($r['type_name']) ?></span>
                <?php if ($r['description']): ?><div class="muted small"><?= e($r['description']) ?></div><?php endif; ?>
                <?php if ($r['notes']): ?><div class="muted small note-line" title="<?= e($r['notes']) ?>"><?= e($r['notes']) ?></div><?php endif; ?></td>
            <td class="r nowrap"><?= $r['mileage'] !== null ? e(number_format((int) $r['mileage'])) . ' km' : '<span class="muted">—</span>' ?></td>
            <td class="r nowrap num-strong"><?= e(money($r['cost'])) ?></td>
            <td class="r nowrap">
              <a class="btn btn-light btn-sm" href="<?= e(url('/services/' . $r['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Edit</a>
              <form method="post" action="<?= e(url('/services/' . $r['id'] . '/delete')) ?>" class="inline-form"
                    data-confirm="Delete this <?= e($r['type_name']) ?> record from <?= e(date('j M Y', strtotime($r['service_date']))) ?>?">
                <?= Csrf::field() ?><input type="hidden" name="from" value="vehicle">
                <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

