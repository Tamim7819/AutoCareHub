<div class="page-head">
  <p class="muted"><?= count($vehicles) ?> vehicle<?= count($vehicles) === 1 ? '' : 's' ?> registered</p>
  <a class="btn btn-primary" href="<?= e(url('/vehicles/create')) ?>"><?= icon('plus', 18) ?> Add vehicle</a>
</div>

<?php if (!$vehicles): ?>
  <div class="card empty-state">
    <img class="empty-car" src="<?= e(asset('images/cars/sedan-blue.svg')) ?>" alt="" width="480" height="230">
    <h2>No vehicles yet</h2>
    <p class="muted">Add your first vehicle to start recording services and reminders.</p>
    <a class="btn btn-primary" href="<?= e(url('/vehicles/create')) ?>"><?= icon('plus', 18) ?> Add your first vehicle</a>
  </div>
<?php else: ?>
  <div class="vehicle-grid">
  <?php foreach ($vehicles as $v): ?>
    <article class="card vcard">
      <a class="vcard-art <?= e(scene_class((int) $v['id'])) ?>" href="<?= e(url('/vehicles/' . $v['id'])) ?>" aria-label="Open <?= e($v['brand'] . ' ' . $v['model']) ?>">
        <img src="<?= e(vehicle_image($v['vehicle_type'], (int) $v['id'])) ?>" alt="" width="480" height="230" loading="lazy">
        <span class="chip"><?= e($v['vehicle_type']) ?></span>
      </a>
      <div class="vcard-body">
        <div class="vcard-title">
          <div>
            <a class="row-title" href="<?= e(url('/vehicles/' . $v['id'])) ?>"><?= e($v['brand'] . ' ' . $v['model']) ?></a>
            <div class="muted small"><?= e($v['manufacturing_year']) ?></div>
          </div>
          <span class="plate"><?= e($v['registration_number']) ?></span>
        </div>
        <dl class="vstats">
          <div><dt>Mileage</dt><dd><?= e(number_format((int) $v['current_mileage'])) ?> km</dd></div>
          <div><dt>Services</dt><dd><?= e($v['service_count']) ?></dd></div>
          <div><dt>Spent</dt><dd><?= e(money($v['total_cost'])) ?></dd></div>
        </dl>
        <div class="vcard-actions">
          <a class="btn btn-light btn-sm" href="<?= e(url('/vehicles/' . $v['id'])) ?>"><?= icon('eye', 16) ?> View</a>
          <a class="btn btn-light btn-sm" href="<?= e(url('/vehicles/' . $v['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Edit</a>
          <form method="post" action="<?= e(url('/vehicles/' . $v['id'] . '/delete')) ?>" class="inline-form"
                data-confirm="Delete <?= e($v['brand'] . ' ' . $v['model']) ?>? Its service records and reminders will be deleted too.">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete</button>
          </form>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
