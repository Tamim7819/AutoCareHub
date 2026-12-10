<section class="container error-box">
  <p class="error-code"><?= e($code) ?></p>
  <h1><?= e($message) ?></h1>
  <p class="muted">Check the address, or go back to the home page.</p>
  <a class="btn btn-primary" href="<?= e(url('/')) ?>">Back to home</a>
</section>
