<section class="auth-wrap">
  <div class="auth-split">
    <aside class="auth-art scene-3" aria-hidden="true">
      <div class="auth-art-text"><strong>Start looking after your vehicles.</strong><span>Free account. Add your first vehicle in a minute.</span></div>
      <img class="car-img" src="<?= e(asset('images/cars/suv-red.svg')) ?>" alt="" width="480" height="230">
    </aside>
  <div class="auth-card">
    <h1>Create your account</h1>
    <p class="muted">Start tracking your vehicles' maintenance.</p>

    <form method="post" action="<?= e(url('/register')) ?>" novalidate>
      <?= Csrf::field() ?>

      <label for="name">Full name
        <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" maxlength="100" required autofocus autocomplete="name"
               class="<?= isset($errors['name']) ? 'invalid' : '' ?>" <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>>
        <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
      </label>

      <label for="email">Email
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" maxlength="150" required autocomplete="email"
               class="<?= isset($errors['email']) ? 'invalid' : '' ?>" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
        <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
      </label>

      <label for="password">Password <span class="hint">(at least 8 characters)</span>
        <input type="password" id="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"
               class="<?= isset($errors['password']) ? 'invalid' : '' ?>" <?= isset($errors['password']) ? 'aria-invalid="true"' : '' ?>>
        <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
      </label>

      <label for="password_confirm">Confirm password
        <input type="password" id="password_confirm" name="password_confirm" minlength="8" maxlength="72" required autocomplete="new-password"
               class="<?= isset($errors['password_confirm']) ? 'invalid' : '' ?>" <?= isset($errors['password_confirm']) ? 'aria-invalid="true"' : '' ?>>
        <?php if (isset($errors['password_confirm'])): ?><span class="field-error"><?= e($errors['password_confirm']) ?></span><?php endif; ?>
      </label>

      <button type="submit" class="btn btn-primary btn-block">Create account</button>
    </form>

    <p class="auth-alt">Already have an account? <a href="<?= e(url('/login')) ?>">Log in</a></p>
  </div>
  </div>
</section>
