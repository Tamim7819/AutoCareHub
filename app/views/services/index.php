<?php if (!$vehicles): ?>
  <div class="card empty-state">
    <span class="empty-icon"><?= icon('car', 40) ?></span>
    <h2>Add a vehicle first</h2>
    <p class="muted">Service records belong to a vehicle. Add one, then you can log its services.</p>
    <a class="btn btn-primary" href="<?= e(url('/vehicles/create')) ?>"><?= icon('plus', 18) ?> Add vehicle</a>
  </div>
<?php else: ?>
  <div class="page-head">
    <form method="get" action="<?= e(url('/services')) ?>" class="filter-bar">
      <label for="vehicle" class="sr-only">Vehicle</label>
      <select id="vehicle" name="vehicle">
        <option value="">All vehicles</option>
        <?php foreach ($vehicles as $v): ?>
          <option value="<?= e($v['id']) ?>" <?= (int) $filterId === (int) $v['id'] ? 'selected' : '' ?>><?= e($v['brand'] . ' ' . $v['model'] . ' · ' . $v['registration_number']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-light">Filter</button>
      <?php if ($filterId): ?><a class="btn btn-light" href="<?= e(url('/services')) ?>">Clear</a><?php endif; ?>
    </form>
    <a class="btn btn-primary" href="<?= e(url('/services/create' . ($filterId ? '?vehicle=' . $filterId : ''))) ?>"><?= icon('plus', 18) ?> Add service record</a>
  </div>

  <div class="stat-grid">
    <div class="stat-card"><span class="stat-label">Records</span><span class="stat-num"><?= count($records) ?></span></div>
    <div class="stat-card"><span class="stat-label">Total spent</span><span class="stat-num"><?= e(money($total)) ?></span></div>
  </div>

  <?php if (!$records): ?>
    <div class="card empty-state">
      <span class="empty-icon"><?= icon('wrench', 40) ?></span>
      <h2>No service records yet</h2>
      <p class="muted">Record oil changes, repairs and inspections to keep a full history.</p>
      <a class="btn btn-primary" href="<?= e(url('/services/create' . ($filterId ? '?vehicle=' . $filterId : ''))) ?>"><?= icon('plus', 18) ?> Add service record</a>
    </div>
  <?php else: ?>
    <div class="card card-flush">
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Date</th><th>Vehicle</th><th>Service</th><th class="r">Mileage</th><th class="r">Cost</th><th class="r">Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach ($records as $r): ?>
            <tr>
              <td class="nowrap"><?= e(date('j M Y', strtotime($r['service_date']))) ?></td>
              <td><a class="row-title" href="<?= e(url('/vehicles/' . $r['car_id'])) ?>"><?= e($r['brand'] . ' ' . $r['model']) ?></a>
                  <div class="muted small"><?= e($r['registration_number']) ?></div></td>
              <td><span class="type-badge"><?= e($r['type_name']) ?></span>
                  <?php if ($r['description']): ?><div class="muted small"><?= e($r['description']) ?></div><?php endif; ?>
                  <?php if ($r['notes']): ?><div class="muted small note-line" title="<?= e($r['notes']) ?>"><?= e($r['notes']) ?></div><?php endif; ?></td>
              <td class="r nowrap"><?= $r['mileage'] !== null ? e(number_format((int) $r['mileage'])) . ' km' : '<span class="muted">—</span>' ?></td>
              <td class="r nowrap num-strong"><?= e(money($r['cost'])) ?></td>
              <td class="r nowrap">
                <a class="btn btn-light btn-sm" href="<?= e(url('/services/' . $r['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Edit</a>
                <form method="post" action="<?= e(url('/services/' . $r['id'] . '/delete')) ?>" class="inline-form"
                      data-confirm="Delete this <?= e($r['type_name']) ?> record from <?= e(date('j M Y', strtotime($r['service_date']))) ?>?">
                  <?= Csrf::field() ?><input type="hidden" name="from" value="list">
                  <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>
