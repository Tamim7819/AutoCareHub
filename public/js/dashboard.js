// Dashboard: loads everything from the JSON API (GET /api/dashboard) with the Fetch API
(function () {
  var root = document.getElementById('dashboard');
  if (!root) return;

  var errorBox = document.getElementById('dash-error');
  var errorText = document.getElementById('dash-error-text');
  var chart = null;
  var showcase = null;

  document.getElementById('dash-retry').addEventListener('click', load);
  load();

  function stat(name) { return root.querySelector('[data-stat="' + name + '"]'); }

  function load() {
    errorBox.hidden = true;
    Api.get('/dashboard').then(render).catch(function (err) {
      errorText.textContent = Api.message(err);
      errorBox.hidden = false;
    });
  }

  // ---------------------------------------------------------------- vehicle showcase (changes every 5 seconds)
  function reminderPill(rem) {
    var a = Api.el('a', 'pill pill-' + rem.status, rem.category + ' · ' + Api.dueText(rem.days_left));
    a.href = Api.baseUrl + '/reminders';
    return a;
  }

  function vehicleSlide(v) {
    var slide = Api.el('div', 'slide scene-' + ((v.id % 6) + 1));
    slide.setAttribute('data-slide', '');

    var info = Api.el('div', 'slide-info');
    info.appendChild(Api.el('span', 'chip', v.vehicle_type + ' · ' + v.manufacturing_year));
    info.appendChild(Api.el('h2', 'slide-title', v.name));
    info.appendChild(Api.el('span', 'plate', v.registration_number));

    var facts = Api.el('div', 'slide-stats');
    [[Number(v.current_mileage).toLocaleString('en-US'), 'km'], [String(v.service_count), v.service_count === 1 ? 'service' : 'services'], [Api.money(v.total_cost), 'spent']].forEach(function (f) {
      var d = Api.el('div');
      d.appendChild(Api.el('b', '', f[0]));
      d.appendChild(Api.el('span', '', f[1]));
      facts.appendChild(d);
    });
    info.appendChild(facts);

    var row = Api.el('div', 'slide-actions');
    if (v.next_reminder) row.appendChild(reminderPill(v.next_reminder));
    else row.appendChild(Api.el('span', 'pill pill-none', 'No open reminders'));
    var link = Api.el('a', 'btn btn-accent btn-sm', 'View details');
    link.href = Api.baseUrl + '/vehicles/' + v.id;
    row.appendChild(link);
    info.appendChild(row);

    var art = Api.el('div', 'slide-art');
    var img = Api.el('img', 'car-img');
    img.src = v.image; img.alt = 'Illustration of ' + v.name; img.width = 480; img.height = 230;
    art.appendChild(img);
    slide.appendChild(info);
    slide.appendChild(art);
    return slide;
  }

  function emptySlide() {
    var slide = Api.el('div', 'slide scene-1');
    slide.setAttribute('data-slide', '');
    var info = Api.el('div', 'slide-info');
    info.appendChild(Api.el('h2', 'slide-title', 'Add your first vehicle'));
    info.appendChild(Api.el('p', 'slide-text', 'Add a car, bike or van to start recording services and reminders.'));
    var link = Api.el('a', 'btn btn-accent', 'Add vehicle');
    link.href = Api.baseUrl + '/vehicles/create';
    info.appendChild(link);
    var art = Api.el('div', 'slide-art');
    var img = Api.el('img', 'car-img');
    img.src = Api.baseUrl + '/images/cars/sedan-blue.svg'; img.alt = ''; img.width = 480; img.height = 230;
    art.appendChild(img);
    slide.appendChild(info);
    slide.appendChild(art);
    return slide;
  }

  function buildShowcase(vehicles) {
    if (showcase) showcase.destroy();
    var box = document.getElementById('showcase-slides');
    box.textContent = '';
    (vehicles.length ? vehicles.map(vehicleSlide) : [emptySlide()]).forEach(function (s) { box.appendChild(s); });
    showcase = new Slideshow(document.getElementById('showcase'), { interval: 5000 });
  }

  // ---------------------------------------------------------------- everything else
  function render(data) {
    var s = data.stats, r = s.reminders;
    buildShowcase(data.vehicles || []);

    stat('vehicles').textContent = s.vehicles;
    stat('services').textContent = s.services;
    stat('open').textContent = r.open;
    stat('reminder-sub').textContent = r.overdue + ' overdue · ' + r['due-soon'] + ' due soon';
    stat('total_expense').textContent = Api.money(s.total_expense);
    root.querySelector('.stat-warn').classList.toggle('has-overdue', r.overdue > 0);

    var hasData = data.monthly_expenses.values.some(function (v) { return v > 0; });
    document.getElementById('chart-empty').hidden = hasData;
    chart = Api.bar(document.getElementById('expense-chart'), chart, data.monthly_expenses.labels, data.monthly_expenses.values, 'Expenses');
    document.querySelector('.chart-box').hidden = !hasData;

    var list = document.getElementById('upcoming-list');
    list.textContent = '';
    if (!data.upcoming_reminders.length) {
      list.appendChild(Api.el('li', 'muted', 'No open reminders. Add one from a vehicle page.'));
    }
    data.upcoming_reminders.forEach(function (rem) {
      var li = Api.el('li', 'plain-item');
      var left = Api.el('div');
      var a = Api.el('a', 'row-title', rem.category + ' · ' + rem.vehicle);
      a.href = Api.baseUrl + '/vehicles/' + rem.vehicle_id;
      left.appendChild(a);
      left.appendChild(Api.el('div', 'muted small', Api.date(rem.due_date) + ' (' + Api.dueText(rem.days_left) + ')'));
      li.appendChild(left);
      li.appendChild(Api.el('span', 'badge badge-' + rem.status, rem.status_label));
      list.appendChild(li);
    });

    var tbody = document.getElementById('recent-body');
    tbody.textContent = '';
    if (!data.recent_services.length) {
      var tr0 = Api.el('tr'); var td0 = Api.el('td', 'muted', 'No service records yet.'); td0.colSpan = 4; tr0.appendChild(td0); tbody.appendChild(tr0);
    }
    data.recent_services.forEach(function (sv) {
      var tr = Api.el('tr');
      tr.appendChild(Api.el('td', 'nowrap', Api.date(sv.service_date)));
      var tdV = Api.el('td'); var a = Api.el('a', 'row-title', sv.vehicle); a.href = Api.baseUrl + '/vehicles/' + sv.vehicle_id; tdV.appendChild(a); tr.appendChild(tdV);
      var tdT = Api.el('td'); tdT.appendChild(Api.el('span', 'type-badge', sv.service_type)); tr.appendChild(tdT);
      tr.appendChild(Api.el('td', 'r num-strong', Api.money(sv.cost)));
      tbody.appendChild(tr);
    });
  }
})();
