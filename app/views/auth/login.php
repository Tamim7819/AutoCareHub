<section class="auth-wrap">
  <div class="auth-split">
    <aside class="auth-art scene-1" aria-hidden="true">
      <div class="auth-art-text"><strong>Welcome back.</strong><span>Your vehicles, services and reminders are waiting.</span></div>
      <img class="car-img" src="<?= e(asset('images/cars/sedan-blue.svg')) ?>" alt="" width="480" height="230">
    </aside>
  <div class="auth-card">
    <h1>Log in</h1>
    <p class="muted">Welcome back. Enter your details to continue.</p>

    <?php if (isset($errors['form'])): ?>
      <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>" novalidate>
      <?= Csrf::field() ?>

      <label for="email">Email
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" maxlength="150" required autofocus autocomplete="email">
      </label>

      <label for="password">Password
        <input type="password" id="password" name="password" maxlength="72" required autocomplete="current-password">
      </label>

      <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>

    <p class="auth-alt">New to <?= e(APP_NAME) ?>? <a href="<?= e(url('/register')) ?>">Create an account</a></p>
  </div>
  </div>
</section>
