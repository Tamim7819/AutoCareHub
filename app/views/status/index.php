<div class="card">
  <h2>Setup check</h2>
  <ul class="checks">
    <li><?= icon('check') ?> PHP <?= e(PHP_VERSION) ?></li>
    <li><?= icon('check') ?> PDO MySQL driver: <?= extension_loaded('pdo_mysql') ? 'loaded' : 'MISSING' ?></li>
    <li><?= icon('check') ?> Connected to database <strong><?= e(DB_NAME) ?></strong> (server <?= e($dbVersion) ?>)</li>
    <li><?= icon('check') ?> Router working: this page was reached through <code><?= e(current_path()) ?></code></li>
  </ul>
</div>

<div class="grid-2">
  <div class="card">
    <h2>Tables and row counts</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Table</th><th class="r">Rows</th></tr></thead>
      <tbody>
      <?php foreach ($counts as $table => $count): ?>
        <tr><td><?= e($table) ?></td><td class="r"><?= e($count) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>

  <div class="card">
    <h2>Service types (read through the ServiceType model)</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>#</th><th>Name</th><th>Reminder category</th></tr></thead>
      <tbody>
      <?php foreach ($serviceTypes as $t): ?>
        <tr><td><?= e($t['id']) ?></td><td><?= e($t['name']) ?></td><td><?= $t['for_reminder'] ? 'Yes' : 'No' ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</div>
<p class="muted">This page is for development. It returns 404 when <code>APP_DEBUG</code> is false. The sidebar pages are built in the next phases.</p>
