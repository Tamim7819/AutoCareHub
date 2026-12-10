/**
 * Small helper layer used by dashboard.js and reports.js.
 *  Api.get('/dashboard')   -> Promise with the "data" part of the JSON API response
 *  Api.message(error)      -> friendly text for any error
 *  Api.el / Api.money / Api.date / Api.bar -> DOM and formatting helpers
 * All text is inserted with textContent, never innerHTML, so data from the server cannot inject HTML (XSS).
 */
window.Api = (function () {
  var body = document.body;
  var apiBase = body.dataset.apiBase || '';
  var baseUrl = body.dataset.baseUrl || '';
  var loginUrl = body.dataset.loginUrl || '/';
  var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

  function get(path, params) {
    var url = apiBase + path;
    if (params) {
      var query = Object.keys(params).map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(params[k]); }).join('&');
      if (query) url += '?' + query;
    }
    return fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (res) {
        return res.json().then(
          function (json) { return { res: res, json: json }; },
          function () { throw new Error('The server sent an unexpected response.'); }
        );
      })
      .then(function (r) {
        if (r.res.status === 401) {                      // session ended: go to the login page
          window.location.href = loginUrl;
          throw new Error('Please log in again.');
        }
        if (!r.res.ok || !r.json.success) {
          throw new Error(r.json.error || 'Request failed (' + r.res.status + ').');
        }
        return r.json.data;
      });
  }

  function message(err) {
    if (err && err.name === 'TypeError') return 'Could not reach the server. Check your connection and try again.';
    return (err && err.message) || 'Something went wrong.';
  }

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined && text !== null) node.textContent = text;
    return node;
  }

  function money(n) {
    return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function date(iso) {                                   // 2026-12-07 -> 7 Dec 2026
    var p = String(iso).split('-');
    return parseInt(p[2], 10) + ' ' + MONTHS[parseInt(p[1], 10) - 1] + ' ' + p[0];
  }

  function dueText(days) {
    if (days === 0) return 'due today';
    if (days === 1) return 'due tomorrow';
    return days > 0 ? 'in ' + days + ' days' : Math.abs(days) + ' day' + (Math.abs(days) === 1 ? '' : 's') + ' overdue';
  }

  /** (Re)draw a bar chart on a canvas. Returns the Chart object so it can be destroyed on the next draw. */
  function bar(canvas, previous, labels, values, label) {
    if (previous) previous.destroy();
    if (typeof Chart === 'undefined') return null;
    return new Chart(canvas, {
      type: 'bar',
      data: { labels: labels, datasets: [{ label: label, data: values, backgroundColor: '#2563eb', borderRadius: 6, maxBarThickness: 46 }] },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return ' ' + money(c.parsed.y); } } } },
        scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return Number(v).toLocaleString('en-US'); } } }, x: { grid: { display: false } } }
      }
    });
  }

  return { get: get, message: message, el: el, money: money, date: date, dueText: dueText, bar: bar, baseUrl: baseUrl };
})();
