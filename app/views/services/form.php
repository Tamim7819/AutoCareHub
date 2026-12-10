<?php
$isEdit = ($mode === 'edit');
$action = $isEdit ? url('/services/' . $id . '/update') : url('/services');
$field  = fn(string $k): string => e($values[$k] ?? '');
$err    = fn(string $k): string => isset($errors[$k]) ? '<span class="field-error">' . e($errors[$k]) . '</span>' : '';
$cls    = fn(string $k): string => isset($errors[$k]) ? ' class="invalid" aria-invalid="true"' : '';
$back   = ($values['car_id'] ?? '') !== '' && ctype_digit((string) $values['car_id']) ? url('/vehicles/' . (int) $values['car_id']) : url('/services');
?>
<div class="card form-card">
  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">Please fix the highlighted fields and try again.</div>
  <?php endif; ?>

  <form method="post" action="<?= e($action) ?>" novalidate>
    <?= Csrf::field() ?>
    <div class="form-grid">
      <label for="car_id">Vehicle
        <select id="car_id" name="car_id" required<?= $cls('car_id') ?>>
          <option value="">Choose a vehicle…</option>
          <?php foreach ($vehicles as $v): ?>
            <option value="<?= e($v['id']) ?>" <?= (string) ($values['car_id'] ?? '') === (string) $v['id'] ? 'selected' : '' ?>><?= e($v['brand'] . ' ' . $v['model'] . ' · ' . $v['registration_number']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $err('car_id') ?>
      </label>

      <label for="service_type_id">Service type
        <select id="service_type_id" name="service_type_id" required<?= $cls('service_type_id') ?>>
          <option value="">Choose a type…</option>
          <?php foreach ($serviceTypes as $t): ?>
            <option value="<?= e($t['id']) ?>" <?= (string) ($values['service_type_id'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $err('service_type_id') ?>
      </label>

      <label for="service_date">Service date
        <input type="date" id="service_date" name="service_date" value="<?= $field('service_date') ?>" min="1950-01-01" max="<?= e($today) ?>" required<?= $cls('service_date') ?>>
        <?= $err('service_date') ?>
      </label>

      <label for="cost">Cost
        <input type="text" id="cost" name="cost" value="<?= $field('cost') ?>" inputmode="decimal" required placeholder="e.g. 1500.50"<?= $cls('cost') ?>>
        <?= $err('cost') ?>
      </label>

      <label for="mileage">Mileage at service (km) <span class="hint">optional</span>
        <input type="number" id="mileage" name="mileage" value="<?= $field('mileage') ?>" min="0" max="9999999" step="1" inputmode="numeric"<?= $cls('mileage') ?>>
        <span class="hint-line">If higher than the vehicle's current mileage, the vehicle is updated.</span>
        <?= $err('mileage') ?>
      </label>

      <label for="description">Short description <span class="hint">optional</span>
        <input type="text" id="description" name="description" value="<?= $field('description') ?>" maxlength="255" placeholder="e.g. Changed oil and filter"<?= $cls('description') ?>>
        <?= $err('description') ?>
      </label>

      <label for="notes" class="full">Notes <span class="hint">optional</span>
        <textarea id="notes" name="notes" rows="4" maxlength="2000"<?= $cls('notes') ?>><?= $field('notes') ?></textarea>
        <?= $err('notes') ?>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add service record' ?></button>
      <a class="btn btn-light" href="<?= e($back) ?>">Cancel</a>
    </div>
  </form>
</div>
