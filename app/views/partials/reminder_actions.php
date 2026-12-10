<?php /** Buttons for one reminder row. Needs $r (reminder) and $from ('list' or 'vehicle'; defaults to list). */ $from = $from ?? 'list'; ?>
<form method="post" action="<?= e(url('/reminders/' . $r['id'] . ($r['is_completed'] ? '/reopen' : '/complete'))) ?>" class="inline-form">
  <?= Csrf::field() ?><input type="hidden" name="from" value="<?= e($from) ?>">
  <button type="submit" class="btn btn-light btn-sm"><?= icon('check', 16) ?> <?= $r['is_completed'] ? 'Reopen' : 'Mark done' ?></button>
</form>
<a class="btn btn-light btn-sm" href="<?= e(url('/reminders/' . $r['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Edit</a>
<form method="post" action="<?= e(url('/reminders/' . $r['id'] . '/delete')) ?>" class="inline-form"
      data-confirm="Delete the <?= e($r['type_name']) ?> reminder due on <?= e(date('j M Y', strtotime($r['due_date']))) ?>?">
  <?= Csrf::field() ?><input type="hidden" name="from" value="<?= e($from) ?>">
  <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete</button>
</form>
