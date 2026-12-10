<?php $pageScripts = ['vendor/chart.umd.min.js', 'api.js', 'slideshow.js', 'dashboard.js']; ?>
<div id="dashboard">
  <div class="greeting">
    <div>
      <h2 class="greeting-title"><?= e($greeting) ?>, <?= e($first) ?></h2>
      <p class="muted"><?= e(date('l, j F Y')) ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/services/create')) ?>"><?= icon('plus', 18) ?> Add service record</a>
  </div>

  <div id="dash-error" class="alert alert-error load-error" role="alert" hidden>
    <span id="dash-error-text">Could not load the dashboard.</span>
    <button type="button" class="btn btn-light btn-sm" id="dash-retry">Try again</button>
  </div>

  <section class="showcase stage" id="showcase" aria-roledescription="carousel" aria-label="Your vehicles">
    <div class="progress" aria-hidden="true"><span data-progress></span></div>
    <div class="slides" id="showcase-slides">
      <div class="slide scene-1 active" data-slide><div class="slide-info"><h2 class="slide-title">Loading your vehicles…</h2></div></div>
    </div>
    <div class="stage-controls" id="showcase-controls">
      <button type="button" class="ctl" data-prev aria-label="Previous vehicle">‹</button>
      <div class="dots" data-dots></div>
      <button type="button" class="ctl" data-toggle aria-label="Pause slideshow">❚❚</button>
      <button type="button" class="ctl" data-next aria-label="Next vehicle">›</button>
    </div>
  </section>

  <div class="stat-grid-4">
    <div class="stat-card"><span class="stat-icon ic-blue"><?= icon('car', 22) ?></span><span class="stat-label">Registered vehicles</span><span class="stat-num" data-stat="vehicles">…</span></div>
    <div class="stat-card"><span class="stat-icon ic-teal"><?= icon('wrench', 22) ?></span><span class="stat-label">Service records</span><span class="stat-num" data-stat="services">…</span></div>
    <div class="stat-card stat-warn"><span class="stat-icon ic-amber"><?= icon('bell', 22) ?></span><span class="stat-label">Upcoming reminders</span><span class="stat-num" data-stat="open">…</span><span class="stat-sub" data-stat="reminder-sub"></span></div>
    <div class="stat-card"><span class="stat-icon ic-violet"><?= icon('chart', 22) ?></span><span class="stat-label">Total maintenance expenses</span><span class="stat-num" data-stat="total_expense">…</span></div>
  </div>

  <div class="grid-2 dash-grid">
    <div class="card">
      <h2>Monthly expenses <span class="hint">last 6 months</span></h2>
      <div class="chart-box"><canvas id="expense-chart" aria-label="Monthly expenses bar chart" role="img"></canvas></div>
      <p class="muted chart-empty" id="chart-empty" hidden>No expenses recorded in the last 6 months.</p>
    </div>
    <div class="card">
      <div class="card-head"><h2>Upcoming maintenance</h2><a href="<?= e(url('/reminders')) ?>">View all</a></div>
      <ul class="plain-list" id="upcoming-list"><li class="muted">Loading…</li></ul>
    </div>
  </div>

  <div class="card card-flush">
    <div class="section-head"><h2>Recent service history</h2><a href="<?= e(url('/services')) ?>">View all</a></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Vehicle</th><th>Service</th><th class="r">Cost</th></tr></thead>
        <tbody id="recent-body"><tr><td colspan="4" class="muted">Loading…</td></tr></tbody>
      </table>
    </div>
  </div>
</div>
