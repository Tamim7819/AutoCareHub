<?php
// Layout for logged-in pages: dark navy sidebar + top bar.
// (Login is built in Phase 4; until then the user shows as "Guest".)
$userName = $_SESSION['user_name'] ?? null;
$navItems = [
    ['/dashboard', 'dashboard', 'Dashboard'],
    ['/vehicles',  'car',       'My Vehicles'],
    ['/services',  'wrench',    'Service History'],
    ['/reminders', 'bell',      'Reminders'],
    ['/reports',   'chart',     'Expense Reports'],
    ['/profile',   'user',      'Profile'],
];
$isActive = fn(string $p): bool => current_path() === $p || str_starts_with(current_path(), $p . '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? APP_NAME) ?> · <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body data-base-url="<?= e(BASE_URL) ?>" data-api-base="<?= e(API_URL) ?>" data-login-url="<?= e(url('/login')) ?>">
<div class="app">
  <aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <a class="brand" href="<?= e(url('/dashboard')) ?>"><span class="mark"><?= icon('gauge') ?></span><?= e(APP_NAME) ?></a>
    <nav class="side-nav">
      <?php foreach ($navItems as [$path, $ic, $label]): ?>
        <a href="<?= e(url($path)) ?>" class="<?= $isActive($path) ? 'active' : '' ?>"<?= $isActive($path) ? ' aria-current="page"' : '' ?>>
          <?= icon($ic) ?><span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php if ($userName): ?>
    <form method="post" action="<?= e(url('/logout')) ?>" class="side-foot">
      <?= Csrf::field() ?>
      <button type="submit" class="side-logout"><?= icon('logout') ?><span>Log out</span></button>
    </form>
    <?php endif; ?>
  </aside>
  <div class="scrim" id="scrim"></div>

  <div class="main">
    <header class="topbar">
      <button type="button" class="icon-btn menu-btn" id="menu-btn" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"><?= icon('menu', 22) ?></button>
      <h1 class="page-title"><?= e($title ?? '') ?></h1>
      <div class="top-user">
        <span class="avatar"><?= e(initial($userName)) ?></span>
        <span class="top-user-name"><?= e($userName ?? 'Guest') ?></span>
      </div>
    </header>
    <main class="page">
      <?php require APP_PATH . '/views/partials/flash.php'; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php foreach (($pageScripts ?? []) as $script): ?>
<script src="<?= e(asset('js/' . $script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
