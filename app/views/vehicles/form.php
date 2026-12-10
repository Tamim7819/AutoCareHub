<?php
$isEdit = ($mode === 'edit');
$action = $isEdit ? url('/vehicles/' . $id . '/update') : url('/vehicles');
$field  = fn(string $k): string => e($values[$k] ?? '');
$err    = fn(string $k): string => isset($errors[$k]) ? '<span class="field-error">' . e($errors[$k]) . '</span>' : '';
$cls    = fn(string $k): string => isset($errors[$k]) ? ' class="invalid" aria-invalid="true"' : '';
?>
<div class="card form-card">
  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">Please fix the highlighted fields and try again.</div>
  <?php endif; ?>

  <form method="post" action="<?= e($action) ?>" novalidate>
    <?= Csrf::field() ?>
    <div class="form-grid">
      <label for="brand">Brand
        <input type="text" id="brand" name="brand" value="<?= $field('brand') ?>" maxlength="50" required autofocus placeholder="e.g. Toyota"<?= $cls('brand') ?>>
        <?= $err('brand') ?>
      </label>

      <label for="model">Model
        <input type="text" id="model" name="model" value="<?= $field('model') ?>" maxlength="50" required placeholder="e.g. Axio"<?= $cls('model') ?>>
        <?= $err('model') ?>
      </label>

      <label for="manufacturing_year">Manufacturing year
        <input type="number" id="manufacturing_year" name="manufacturing_year" value="<?= $field('manufacturing_year') ?>" min="1950" max="<?= (int) date('Y') + 1 ?>" required placeholder="e.g. 2018"<?= $cls('manufacturing_year') ?>>
        <?= $err('manufacturing_year') ?>
      </label>

      <label for="vehicle_type">Vehicle type
        <select id="vehicle_type" name="vehicle_type" required<?= $cls('vehicle_type') ?>>
          <?php foreach (Vehicle::TYPES as $type): ?>
            <option value="<?= e($type) ?>" <?= ($values['vehicle_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $err('vehicle_type') ?>
      </label>

      <label for="registration_number">Registration number
        <input type="text" id="registration_number" name="registration_number" value="<?= $field('registration_number') ?>" maxlength="30" required placeholder="e.g. DHAKA METRO-GA 12-3456"<?= $cls('registration_number') ?>>
        <?= $err('registration_number') ?>
      </label>

      <label for="current_mileage">Current mileage (km)
        <input type="number" id="current_mileage" name="current_mileage" value="<?= $field('current_mileage') ?>" min="0" max="9999999" step="1" inputmode="numeric"<?= $cls('current_mileage') ?>>
        <?= $err('current_mileage') ?>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add vehicle' ?></button>
      <a class="btn btn-light" href="<?= e($isEdit ? url('/vehicles/' . $id) : url('/vehicles')) ?>">Cancel</a>
    </div>
  </form>
</div>
