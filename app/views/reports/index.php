<?php $pageScripts = ['vendor/chart.umd.min.js', 'api.js', 'reports.js']; ?>
<div id="reports">
  <div id="rep-error" class="alert alert-error load-error" role="alert" hidden>
    <span id="rep-error-text">Could not load the report.</span>
    <button type="button" class="btn btn-light btn-sm" id="rep-retry">Try again</button>
  </div>

  <div class="page-head">
    <label for="year-select" class="inline-label">Year
      <select id="year-select" class="year-select"><option>…</option></select>
    </label>
  </div>

  <div class="stat-grid-4 stat-grid-3">
    <div class="stat-card"><span class="stat-label" id="lbl-year-total">Spent this year</span><span class="stat-num" data-rep="total_year">…</span></div>
    <div class="stat-card"><span class="stat-label">Spent all time</span><span class="stat-num" data-rep="total_all">…</span></div>
    <div class="stat-card"><span class="stat-label">Services this year</span><span class="stat-num" data-rep="services_year">…</span></div>
  </div>

  <div class="card">
    <h2>Monthly expenses</h2>
    <div class="chart-box"><canvas id="monthly-chart" aria-label="Monthly expenses bar chart" role="img"></canvas></div>
  </div>

  <div class="grid-2">
    <div class="card card-flush">
      <div class="section-head"><h2>Expenses by vehicle</h2></div>
      <div class="table-wrap"><table>
        <thead><tr><th>Vehicle</th><th class="r">Services</th><th class="r">Total</th></tr></thead>
        <tbody id="vehicle-body"><tr><td colspan="3" class="muted">Loading…</td></tr></tbody>
      </table></div>
    </div>
    <div class="card card-flush">
      <div class="section-head"><h2>Expenses by service type</h2></div>
      <div class="table-wrap"><table>
        <thead><tr><th>Type</th><th class="r">Services</th><th class="r">Total</th></tr></thead>
        <tbody id="type-body"><tr><td colspan="3" class="muted">Loading…</td></tr></tbody>
      </table></div>
    </div>
  </div>
</div>
