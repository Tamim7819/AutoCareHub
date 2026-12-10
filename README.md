# AutoCareHub: Smart Vehicle Maintenance & Service Management System

A Web Engineering project built with Core PHP (OOP, MVC), MySQL (PDO), HTML5, CSS3, Vanilla JavaScript, the Fetch API and Chart.js.

Users can register, add vehicles, record services and their costs, set maintenance reminders (status is calculated automatically), and see a dashboard and expense reports with charts.

## Setup (XAMPP)

1. Copy this folder to `C:\xampp\htdocs\AutoCareHub`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin) → **Import** → choose `database/autocarehub_db.sql` → **Import**.
4. If `config/config.php` does not exist, copy `config/config.example.php` to `config/config.php` and check the database user and password.
5. Open http://localhost/AutoCareHub/public/ and register an account.

Requirements: PHP 8.1 or newer (XAMPP 8.1+), Apache with `mod_rewrite`, MySQL 5.7+ or MariaDB 10.2+.

## Pages

| Page | URL |
|---|---|
| Landing, Register, Login | `/`, `/register`, `/login` |
| Dashboard | `/dashboard` |
| My Vehicles, Add, Edit, Details | `/vehicles`, `/vehicles/create`, `/vehicles/{id}/edit`, `/vehicles/{id}` |
| Service History, Add, Edit | `/services`, `/services/create`, `/services/{id}/edit` |
| Maintenance Reminders, Add, Edit | `/reminders`, `/reminders/create`, `/reminders/{id}/edit` |
| Expense Reports | `/reports` |
| Profile | `/profile` |

All URLs start with `http://localhost/AutoCareHub/public`. `/status` is a development check page and only works when `APP_DEBUG` is `true` in `config/config.php`.

## Look and feel

- Landing page with a car slideshow that changes every 5 seconds (pause button, arrows, dots; pauses on hover; respects "reduce motion").
- Dashboard banner that rotates through **your own vehicles** every 5 seconds, showing plate, mileage, spending and the next reminder.
- Every vehicle gets an illustration matched to its type (sedan, hatchback, SUV, microbus, pickup, motorcycle).
- **Use your own photos on the landing page:** put `.jpg`, `.png` or `.webp` files in `public/images/hero/` and they replace the illustrations automatically (see the README.txt in that folder).

## JSON API (GET only, login required)

Base: `http://localhost/AutoCareHub/api`

`/dashboard`, `/vehicles`, `/vehicles/{id}`, `/services?vehicle=ID`, `/reminders?status=overdue|due-soon|upcoming|completed`, `/expenses?year=YYYY`

Responses are `{"success": true, "data": ...}` or `{"success": false, "error": "..."}`.

## Project structure

```
api/         JSON API entry point
app/         bootstrap.php, controllers/, models/, views/, core/
config/      config.example.php (config.php is local, ignored by Git)
database/    autocarehub_db.sql
docs/        PROJECT_REPORT.md, VIVA_GUIDE_BN.md, ER / use case / architecture diagrams
public/      index.php, css/, js/ (slideshow.js, dashboard.js ..., vendor/chart.umd.min.js), images/cars (36 SVG illustrations), images/hero (your photos)
routes/      web.php, api.php
```

## Security features

Prepared statements (PDO), output escaping, CSRF tokens on all POST forms, `password_hash()` / `password_verify()`, session ID regeneration at login, HttpOnly + SameSite cookies, per-user data access (IDOR protection), login throttling, Content-Security-Policy and other security headers, blocked web access to `app/`, `config/`, `database/`, `routes/`.

## Documentation

- `docs/PROJECT_REPORT.md`: introduction, requirements, diagrams, database, architecture, testing, conclusion
- `docs/VIVA_GUIDE_BN.md`: file-by-file explanation, request flow, security, SQL, demo script and viva questions (Bangla)

## Troubleshooting

| Problem | Fix |
|---|---|
| 404 on every page except the home page | Enable `mod_rewrite` and `AllowOverride All` in XAMPP's `httpd.conf`, restart Apache |
| "Could not connect to the database" | Start MySQL, import `database/autocarehub_db.sql`, check `config/config.php` |
| Styles look old | Hard refresh with Ctrl+F5 |
| Form says it expired (403) | Reload the page and submit again |
| Wrong "today" date | `APP_TIMEZONE` in `config/config.php` (default `Asia/Dhaka`) |

Status: all phases complete.

Chart.js 4 is bundled under the MIT licence (`public/js/vendor/chart.umd.min.js`).
