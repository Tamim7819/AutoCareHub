<?php
$err  = fn(array $e, string $k): string => isset($e[$k]) ? '<span class="field-error">' . e($e[$k]) . '</span>' : '';
$cls  = fn(array $e, string $k): string => isset($e[$k]) ? ' class="invalid" aria-invalid="true"' : '';
?>
<div class="grid-2 profile-grid">
  <div class="card">
    <h2>Your details</h2>
    <form method="post" action="<?= e(url('/profile')) ?>" novalidate>
      <?= Csrf::field() ?>
      <label for="name">Full name
        <input type="text" id="name" name="name" value="<?= e($values['name']) ?>" maxlength="100" required<?= $cls($profileErrors, 'name') ?>>
        <?= $err($profileErrors, 'name') ?>
      </label>
      <label for="email">Email <span class="hint">cannot be changed</span>
        <input type="email" id="email" value="<?= e($user['email']) ?>" disabled>
      </label>
      <label for="phone">Phone <span class="hint">optional</span>
        <input type="tel" id="phone" name="phone" value="<?= e($values['phone']) ?>" maxlength="20"<?= $cls($profileErrors, 'phone') ?>>
        <?= $err($profileErrors, 'phone') ?>
      </label>
      <button type="submit" class="btn btn-primary">Save changes</button>
    </form>
    <dl class="info-grid account-info">
      <div><dt>Member since</dt><dd><?= e(date('j M Y', strtotime($user['created_at']))) ?></dd></div>
      <div><dt>Vehicles</dt><dd><?= e($totals['vehicles']) ?></dd></div>
      <div><dt>Service records</dt><dd><?= e($totals['services']) ?></dd></div>
    </dl>
  </div>

  <div class="card">
    <h2>Change password</h2>
    <form method="post" action="<?= e(url('/profile/password')) ?>" novalidate>
      <?= Csrf::field() ?>
      <label for="current_password">Current password
        <input type="password" id="current_password" name="current_password" maxlength="72" required autocomplete="current-password"<?= $cls($passwordErrors, 'current_password') ?>>
        <?= $err($passwordErrors, 'current_password') ?>
      </label>
      <label for="new_password">New password <span class="hint">at least 8 characters</span>
        <input type="password" id="new_password" name="new_password" minlength="8" maxlength="72" required autocomplete="new-password"<?= $cls($passwordErrors, 'new_password') ?>>
        <?= $err($passwordErrors, 'new_password') ?>
      </label>
      <label for="new_password_confirm">Confirm new password
        <input type="password" id="new_password_confirm" name="new_password_confirm" minlength="8" maxlength="72" required autocomplete="new-password"<?= $cls($passwordErrors, 'new_password_confirm') ?>>
        <?= $err($passwordErrors, 'new_password_confirm') ?>
      </label>
      <button type="submit" class="btn btn-primary">Change password</button>
    </form>
  </div>
</div>
