// Expense reports: loads GET /api/expenses?year=YYYY with the Fetch API and draws the chart and tables
(function () {
  var root = document.getElementById('reports');
  if (!root) return;

  var select = document.getElementById('year-select');
  var errorBox = document.getElementById('rep-error');
  var errorText = document.getElementById('rep-error-text');
  var chart = null;
  var currentYear = null;

  select.addEventListener('change', function () { load(select.value); });
  document.getElementById('rep-retry').addEventListener('click', function () { load(currentYear); });
  load(null);

  function rep(name) { return root.querySelector('[data-rep="' + name + '"]'); }

  function load(year) {
    errorBox.hidden = true;
    Api.get('/expenses', year ? { year: year } : null).then(render).catch(function (err) {
      errorText.textContent = Api.message(err);
      errorBox.hidden = false;
    });
  }

  function emptyRow(tbody, text, cols) {
    var tr = Api.el('tr'); var td = Api.el('td', 'muted', text); td.colSpan = cols; tr.appendChild(td); tbody.appendChild(tr);
  }

  function render(d) {
    currentYear = d.year;

    // year dropdown
    select.textContent = '';
    d.years.forEach(function (y) {
      var o = Api.el('option', '', String(y)); o.value = y; o.selected = (y === d.year); select.appendChild(o);
    });

    document.getElementById('lbl-year-total').textContent = 'Spent in ' + d.year;
    rep('total_year').textContent = Api.money(d.total_year);
    rep('total_all').textContent = Api.money(d.total_all);
    var count = d.by_vehicle.reduce(function (n, v) { return n + v.service_count; }, 0);
    rep('services_year').textContent = count;

    chart = Api.bar(document.getElementById('monthly-chart'), chart, d.monthly.labels, d.monthly.values, 'Expenses');

    var vBody = document.getElementById('vehicle-body');
    vBody.textContent = '';
    if (!d.by_vehicle.length) emptyRow(vBody, 'No vehicles yet.', 3);
    d.by_vehicle.forEach(function (v) {
      var tr = Api.el('tr'); var td = Api.el('td');
      var a = Api.el('a', 'row-title', v.name); a.href = Api.baseUrl + '/vehicles/' + v.id;
      td.appendChild(a); td.appendChild(Api.el('div', 'muted small', v.registration_number)); tr.appendChild(td);
      tr.appendChild(Api.el('td', 'r', v.service_count));
      tr.appendChild(Api.el('td', 'r num-strong', Api.money(v.total_cost)));
      vBody.appendChild(tr);
    });

    var tBody = document.getElementById('type-body');
    tBody.textContent = '';
    if (!d.by_type.length) emptyRow(tBody, 'No services recorded in ' + d.year + '.', 3);
    d.by_type.forEach(function (t) {
      var tr = Api.el('tr');
      var td = Api.el('td'); td.appendChild(Api.el('span', 'type-badge', t.name)); tr.appendChild(td);
      tr.appendChild(Api.el('td', 'r', t.service_count));
      tr.appendChild(Api.el('td', 'r num-strong', Api.money(t.total_cost)));
      tBody.appendChild(tr);
    });
  }
})();
