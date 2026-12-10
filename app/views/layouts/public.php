<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? APP_NAME) ?> · <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="public-body">
  <header class="pub-nav">
    <div class="container pub-nav-inner">
      <a class="brand" href="<?= e(url('/')) ?>"><span class="mark"><?= icon('gauge') ?></span><?= e(APP_NAME) ?></a>
      <nav class="pub-links">
        <?php if (current_path() === '/'): ?>
          <a class="pub-anchor" href="#features">Features</a>
          <a class="pub-anchor" href="#how">How it works</a>
        <?php endif; ?>
        <?php if (Auth::check()): ?>
          <a href="<?= e(url('/dashboard')) ?>">Dashboard</a>
          <form method="post" action="<?= e(url('/logout')) ?>" class="inline-form">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-outline btn-sm">Log out</button>
          </form>
        <?php else: ?>
          <a href="<?= e(url('/login')) ?>">Log in</a>
          <a class="btn btn-primary btn-sm" href="<?= e(url('/register')) ?>">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main>
    <?php if ($flashes = Session::pullFlash()): ?>
      <div class="container pt"><?php foreach ($flashes as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
  <footer class="pub-footer"><div class="container">© <?= date('Y') ?> <?= e(APP_NAME) ?> · Web Engineering project</div></footer>
  <script src="<?= e(asset('js/app.js')) ?>"></script>
  <?php foreach (($pageScripts ?? []) as $script): ?>
  <script src="<?= e(asset('js/' . $script)) ?>"></script>
  <?php endforeach; ?>
</body>
</html>
