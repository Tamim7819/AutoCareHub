<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Server error · <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="public-body">
  <section class="container error-box">
    <p class="error-code">500</p>
    <h1>Something went wrong on our side.</h1>
    <?php if (!empty($debugMessage)): ?>
      <p class="alert alert-error"><?= e($debugMessage) ?></p>
    <?php else: ?>
      <p class="muted">Please try again in a moment.</p>
    <?php endif; ?>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Back to home</a>
  </section>
</body>
</html>
