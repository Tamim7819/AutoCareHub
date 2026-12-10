<?php
$isEdit = ($mode === 'edit');
$action = $isEdit ? url('/reminders/' . $id . '/update') : url('/reminders');
$field  = fn(string $k): string => e($values[$k] ?? '');
$err    = fn(string $k): string => isset($errors[$k]) ? '<span class="field-error">' . e($errors[$k]) . '</span>' : '';
$cls    = fn(string $k): string => isset($errors[$k]) ? ' class="invalid" aria-invalid="true"' : '';
$back   = ($values['car_id'] ?? '') !== '' && ctype_digit((string) $values['car_id']) ? url('/vehicles/' . (int) $values['car_id']) : url('/reminders');
?>
<div class="card form-card">
  <?php if ($errors): ?><div class="alert alert-error" role="alert">Please fix the highlighted fields and try again.</div><?php endif; ?>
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

      <label for="service_type_id">Category
        <select id="service_type_id" name="service_type_id" required<?= $cls('service_type_id') ?>>
          <option value="">Choose a category…</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= e($c['id']) ?>" <?= (string) ($values['service_type_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $err('service_type_id') ?>
      </label>

      <label for="due_date">Due date
        <input type="date" id="due_date" name="due_date" value="<?= $field('due_date') ?>" required<?= $cls('due_date') ?>>
        <?= $err('due_date') ?>
      </label>

      <label for="notes">Notes <span class="hint">optional</span>
        <input type="text" id="notes" name="notes" value="<?= $field('notes') ?>" maxlength="255" placeholder="e.g. Use 5W-30 oil"<?= $cls('notes') ?>>
        <?= $err('notes') ?>
      </label>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add reminder' ?></button>
      <a class="btn btn-light" href="<?= e($back) ?>">Cancel</a>
    </div>
  </form>
</div>
