# AutoCareHub: Smart Vehicle Maintenance & Service Management System

**Course:** Web Engineering  **Technology:** Core PHP (OOP, MVC), MySQL (PDO), HTML5, CSS3, Vanilla JavaScript, Fetch API, Chart.js

> Fill in before submission: student name, ID, section, teacher, date.

---

## 1. Introduction

AutoCareHub is a dynamic web application that helps vehicle owners keep an organised record of their vehicles, service history, maintenance reminders and maintenance spending. A registered user can add several vehicles, log every service with its cost and mileage, set reminders for upcoming maintenance, and see charts and reports of how much has been spent.

The system is built with Core PHP using the Model-View-Controller (MVC) pattern, a MySQL database accessed through PDO, and a JSON API that the browser calls with the JavaScript Fetch API. It demonstrates the main Web Engineering concepts: server-side programming, relational database design, CRUD operations, session-based authentication, web security, asynchronous data loading and layered architecture.

## 2. Problem Statement

Vehicle owners often forget when the last oil change or tyre service was done, lose service receipts, and cannot tell how much a vehicle has cost them over the year. Notes on paper or in a phone are scattered, easy to lose and cannot be summarised. Missed maintenance leads to breakdowns and higher repair costs.

AutoCareHub provides one secure web place where each owner can store vehicle information, record every service, track upcoming and overdue maintenance, and view expense summaries.

## 3. Objectives

1. Build a dynamic web application with PHP and MySQL using the MVC architecture.
2. Provide secure registration, login, logout and session management.
3. Let users manage vehicles, service records and maintenance reminders (CRUD).
4. Calculate reminder status automatically (Upcoming, Due Soon, Overdue, Completed).
5. Track total, per-vehicle, per-type and monthly maintenance expenses and show them in charts.
6. Provide a JSON API and load data with the Fetch API without reloading the page.
7. Apply web security practices (prepared statements, output escaping, CSRF tokens, authorization checks, password hashing).
8. Provide a responsive, professional user interface.

## 4. Functional Requirements

| ID | Requirement |
|---|---|
| FR-1 | A visitor can register with name, email and password; email must be unique. |
| FR-2 | A registered user can log in and log out; sessions identify the user. |
| FR-3 | Only logged-in users can open protected pages; guests are redirected to the login page. |
| FR-4 | A user can add, view, edit and delete vehicles (brand, model, year, registration number, type, mileage). |
| FR-5 | A user can add, view, edit and delete service records (vehicle, service type, date, cost, mileage, description, notes). |
| FR-6 | Saving a service with a higher mileage updates the vehicle's current mileage. |
| FR-7 | A user can add, view, edit and delete maintenance reminders (vehicle, category, due date, notes). |
| FR-8 | The system calculates reminder status: Completed, Overdue, Due Soon (within 7 days) or Upcoming. |
| FR-9 | A user can mark a reminder completed and reopen it. |
| FR-10 | The dashboard shows vehicle count, service count, open reminders, total expenses, a 6-month expense chart, upcoming maintenance and recent services. |
| FR-11 | The expense report shows spending by month (chart), by vehicle and by service type for a selected year. |
| FR-12 | The service history and reminder lists can be filtered (by vehicle, by status). |
| FR-13 | A user can update name and phone and change the password. |
| FR-14 | A user can only see and change their own data. |
| FR-15 | A JSON API provides dashboard, vehicles, services, reminders and expenses data. |
| FR-16 | The landing page shows a vehicle slideshow that changes every 5 seconds; the dashboard shows a rotating banner of the user's own vehicles with their key figures. |

## 5. Non-Functional Requirements

| Area | Requirement |
|---|---|
| Security | Prepared statements, output escaping, CSRF tokens on every POST, password hashing, session regeneration on login, authorization on every record, security headers (CSP, X-Frame-Options, nosniff), login throttling. |
| Usability | Clear success and error messages, empty states, confirmation before delete, responsive layout for desktop and mobile, keyboard-visible focus. |
| Performance | Indexed foreign keys and date columns; aggregate queries done in SQL; one shared database connection per request. |
| Maintainability | MVC separation, one class per file, shared helpers, consistent naming, comments where logic is not obvious. |
| Reliability | Server-side validation of every input, database constraints (foreign keys, unique, check), friendly error pages, errors logged not displayed in production mode. |
| Portability | Runs on XAMPP (Apache, PHP 8.x, MySQL/MariaDB); no framework or build step; Chart.js is bundled locally so it works offline. |
| Compatibility | Modern browsers (Chrome, Edge, Firefox, Safari). |

## 6. Use Case Diagram

![Use case diagram](use-case-diagram.png)

| Use case | Actor | Description |
|---|---|---|
| View landing page | Guest | Read about the system. |
| Register account | Guest | Create an account with validated details. |
| Log in | Guest | Start a session with email and password. |
| Manage vehicles | Registered user | Add, view, edit, delete own vehicles. |
| Manage service records | Registered user | Add, view, edit, delete service records; filter by vehicle. |
| Manage maintenance reminders | Registered user | Add, view, edit, delete reminders; filter by status and vehicle. |
| Mark reminder completed / reopen | Registered user | Close or reopen a reminder. |
| View dashboard | Registered user | See statistics and charts loaded from the JSON API. |
| View expense reports | Registered user | See spending by month, vehicle and type for a year. |
| Update profile / change password / log out | Registered user | Maintain account details and end the session. |

## 7. Database Design

### 7.1 ER diagram

![ER diagram](er-diagram.png)

### 7.2 Relationships

- One **user** has many **cars** (`cars.user_id` references `users.id`, ON DELETE CASCADE).
- One **car** has many **service records** and many **maintenance reminders** (ON DELETE CASCADE).
- One **service type** is used by many service records and many reminders (ON DELETE RESTRICT).

### 7.3 Schema summary

| Table | Columns | Constraints |
|---|---|---|
| `users` | id, name, email, password_hash, phone, created_at, updated_at | PK id; UNIQUE email |
| `service_types` | id, name, for_reminder | PK id; UNIQUE name; seeded with 7 reference rows |
| `cars` | id, user_id, brand, model, manufacturing_year, registration_number, vehicle_type, current_mileage, created_at, updated_at | PK id; FK user_id; UNIQUE (user_id, registration_number) |
| `service_records` | id, car_id, service_type_id, service_date, cost, mileage, description, notes, created_at, updated_at | PK id; FK car_id, service_type_id; CHECK cost >= 0; indexes (car_id, service_date), (service_date) |
| `maintenance_reminders` | id, car_id, service_type_id, due_date, notes, is_completed, completed_at, created_at, updated_at | PK id; FK car_id, service_type_id; indexes (car_id, due_date), (is_completed, due_date) |

Design decisions:

- **Registration number is unique per user, not globally**, because a sold vehicle may be registered again by its new owner.
- **Cost is `DECIMAL(10,2)`**, not `FLOAT`, so money is exact.
- **Reminder status is not stored.** It is calculated from `due_date` and `is_completed` each time, so it never becomes stale.
- **`service_types` is a lookup table** used by both services and reminders, so names are consistent and reports can group by type.

The complete SQL is in `database/autocarehub_db.sql`.

## 8. System Architecture

![Architecture diagram](architecture-diagram.png)

**MVC roles.** Models (`app/models`) contain all SQL. Controllers (`app/controllers`) read input, validate it, call models and choose a view. Views (`app/views`) contain HTML with escaped output. `app/core` holds shared classes (Router, Database, Session, Csrf, Auth, base Controller and Model).

**Request flow (web page).** Apache `.htaccess` sends the request to `public/index.php`, which loads `app/bootstrap.php` (config, helpers, autoloader, security headers, session). The `Router` matches the URL and method to `Controller@action`. The controller checks login (`requireAuth()`), CSRF (`verifyCsrf()` for POST), validates input, calls models and renders a view inside a layout.

**Request flow (API).** `api/index.php` uses the same bootstrap and Router with `routes/api.php`. `ApiController` returns JSON in the form `{"success": true, "data": ...}` or `{"success": false, "error": "..."}`. Guests get HTTP 401 JSON instead of a redirect.

**Folder structure**

```
AutoCareHub/
├── api/            index.php, .htaccess        (JSON API entry point)
├── app/
│   ├── bootstrap.php
│   ├── controllers/  Auth, Dashboard, Vehicle, Service, Reminder, Report, Profile, Api, Home, Error
│   ├── models/       User, Vehicle, ServiceRecord, ServiceType, Reminder, Report
│   ├── core/         Router, Database, Controller, Model, Session, Csrf, Auth, helpers
│   └── views/        layouts, partials, auth, dashboard, vehicles, services, reminders, reports, profile, errors
├── config/         config.example.php (config.php is local and ignored by Git)
├── database/       autocarehub_db.sql
├── docs/           report, viva guide, diagrams
├── public/         index.php, .htaccess, css/, js/ (api.js, dashboard.js, reports.js, vendor/chart.umd.min.js)
└── routes/         web.php, api.php
```

## 9. Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 / CSS3 | Page structure, responsive navy-and-white theme |
| Vanilla JavaScript | Sidebar, confirmations, Fetch API dashboard and reports |
| Core PHP 8 (OOP) | Controllers, models, router, security |
| MySQL / MariaDB with PDO | Relational data, prepared statements |
| Fetch API + JSON | Asynchronous loading of dashboard and report data |
| Chart.js 4 (MIT licence, bundled) | Expense charts |
| Git and GitHub | Version control |

## 10. Implementation Summary

| Module | Main files |
|---|---|
| Authentication | `AuthController`, `User`, `Auth`, `Session`, `Csrf`, views `auth/*` |
| Vehicles | `VehicleController`, `Vehicle`, views `vehicles/*` |
| Service records | `ServiceController`, `ServiceRecord`, views `services/*` |
| Reminders | `ReminderController`, `Reminder`, `helpers.php` (`reminder_status`), views `reminders/*` |
| Dashboard and reports | `DashboardController`, `ReportController`, `Report`, `public/js/dashboard.js`, `reports.js` |
| JSON API | `ApiController`, `api/index.php`, `routes/api.php`, `public/js/api.js` |
| Profile | `ProfileController`, view `profile/index.php` |

### Web routes

| Method | URL | Action |
|---|---|---|
| GET | `/` | Landing page |
| GET, POST | `/register`, `/login` | Registration, login |
| POST | `/logout` | Logout |
| GET | `/dashboard`, `/reports`, `/profile` | Pages |
| POST | `/profile`, `/profile/password` | Update details, change password |
| GET | `/vehicles`, `/vehicles/create`, `/vehicles/{id}`, `/vehicles/{id}/edit` | Vehicle pages |
| POST | `/vehicles`, `/vehicles/{id}/update`, `/vehicles/{id}/delete` | Vehicle changes |
| GET | `/services`, `/services/create`, `/services/{id}/edit` | Service pages |
| POST | `/services`, `/services/{id}/update`, `/services/{id}/delete` | Service changes |
| GET | `/reminders`, `/reminders/create`, `/reminders/{id}/edit` | Reminder pages |
| POST | `/reminders`, `/reminders/{id}/update`, `/reminders/{id}/complete`, `/reminders/{id}/reopen`, `/reminders/{id}/delete` | Reminder changes |

### JSON API (GET only, login required)

| Endpoint | Returns |
|---|---|
| `/api/dashboard` | statistics, last-6-months expenses, 5 upcoming reminders, 5 recent services |
| `/api/vehicles`, `/api/vehicles/{id}` | vehicle list or one vehicle with statistics |
| `/api/services?vehicle=ID` | service records, count and total cost |
| `/api/reminders?status=overdue\|due-soon\|upcoming\|completed&vehicle=ID` | reminders with calculated status |
| `/api/expenses?year=YYYY` | monthly totals, totals by vehicle and by type, available years |

### 10.1 User interface

The interface uses a dark navy and white theme with a blue accent, a sidebar for navigation, statistic cards, clean tables and a responsive layout. Vehicles are shown with illustrations matched to their type. Screenshots (taken from the running application with demo data):

| Screen | Image |
|---|---|
| Landing page | ![Landing page](screenshots/landing-page.png) |
| Login | ![Login](screenshots/login-page.png) |
| Dashboard (rotates through the user's vehicles every 5 seconds) | ![Dashboard](screenshots/dashboard.png) |
| Dashboard, next vehicle | ![Dashboard next vehicle](screenshots/dashboard-next-vehicle.png) |
| My Vehicles | ![My Vehicles](screenshots/my-vehicles.png) |
| Vehicle details | ![Vehicle details](screenshots/vehicle-details.png) |
| Expense reports | ![Expense reports](screenshots/expense-reports.png) |
| Mobile (landing and dashboard) | ![Mobile landing](screenshots/mobile-landing.png) ![Mobile dashboard](screenshots/mobile-dashboard.png) |

**Slideshow.** `public/js/slideshow.js` uses `setInterval` to move to the next slide every 5 seconds. It pauses while the pointer or keyboard focus is inside, while the browser tab is hidden, and when the user presses the pause button; it does not auto-play for users who asked for reduced motion. Slides are `aria-hidden` when not visible and the controls have text labels. The vehicle illustrations are original SVG files in `public/images/cars` (6 vehicle types in 6 colours); a vehicle's colour is chosen from its id so it always looks the same. Own photos placed in `public/images/hero` replace the landing illustrations.

## 11. Security Implementation

| Threat | Protection in AutoCareHub |
|---|---|
| SQL injection | PDO prepared statements with real (non-emulated) preparation in every query. |
| Cross-Site Scripting | `htmlspecialchars()` through the `e()` helper on all output; JavaScript uses `textContent`; Content-Security-Policy header allows only same-origin scripts and styles. |
| CSRF | A random token (`random_bytes`) per session in every POST form, checked with `hash_equals()`; logout and delete are POST-only. |
| Broken access control / IDOR | Every query is scoped by `user_id` (directly or through `cars`); another user's record gives 404; the vehicle chosen in a form is re-checked on the server. |
| Weak passwords storage | `password_hash()` (bcrypt) and `password_verify()`; hashes upgraded with `password_needs_rehash()`. |
| Session attacks | `session_regenerate_id(true)` at login and password change; HttpOnly and SameSite=Lax cookie; strict session mode; 2-hour idle timeout; session destroyed at logout; private pages sent with `Cache-Control: no-store`. |
| User enumeration | One generic login error and a dummy hash check for unknown emails. |
| Brute force | 5 failed logins lock the login for 5 minutes (per browser session). |
| Clickjacking / MIME sniffing | `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`. |
| Information leakage | Errors are logged, a friendly page is shown; details appear only when `APP_DEBUG` is true; Apache `.htaccess` denies direct web access to `app/`, `config/`, `database/`, `routes/`; credentials are in `config.php`, which Git ignores. |
| Open redirect | The "return to" value after delete or complete is whitelisted. |

## 12. Testing Documentation

### 12.1 Strategy

Every feature was tested with automated scripts that run the real application against a real MySQL-compatible database and check HTTP status codes, redirects, page content, database rows and JSON output. The dashboard and report JavaScript was tested in a simulated browser DOM (jsdom) against the live API. Manual checks listed in 12.3 were done in the browser.

### 12.2 Automated test results

| Area | Checks | Result |
|---|---|---|
| Authentication (register, login, logout, hashing, lockout, session regeneration, SQL injection, XSS) | 37 | All passed |
| Vehicles CRUD (validation, duplicates, Bangla registration numbers, cascade delete, authorization) | 44 | All passed |
| Service records CRUD (validation, timezone, mileage sync, filters, authorization) | 62 | All passed |
| Reminders, profile and page shells (status boundaries, complete/reopen, password change) | 98 | All passed |
| JSON API and security (shape, totals, monthly buckets, 401/404/405, CSRF on every POST route, IDOR matrix, headers, cookies) | 93 | All passed |
| Visuals (illustrations valid and served, colour/type mapping, own-photo override, dashboard vehicle data, greeting) | 44 | All passed |
| Browser JavaScript in a simulated DOM (dashboard, reports, slideshow: auto-change after 5 s, pause, play, hover, prev/next, dots, error handling, XSS safety) | 57 | All passed |
| **Total** | **435** | **All passed** |

The application was also opened in a real Chromium browser with demo data: both slideshows changed slide after about 5 seconds, the Chart.js charts were painted, there were no console errors or Content-Security-Policy violations, and the mobile layout had no horizontal scrolling.

Limits of the automated tests: charts were checked through their configuration (labels and values) and by confirming that pixels were drawn; Apache `.htaccess` rules (pretty URLs, blocked folders) were checked manually because the test server was not Apache.

### 12.3 Test cases (manual and automated)

| # | Test | Steps | Expected result |
|---|---|---|---|
| T1 | Register with invalid data | Submit empty form, bad email, 3-character password, mismatching confirmation | Field errors shown, nothing saved |
| T2 | Register valid | Valid data | Account created, redirected to dashboard, password stored as hash |
| T3 | Duplicate email | Register same email again | "already exists" error |
| T4 | Wrong password | Log in with wrong password | One generic error message |
| T5 | Brute force | 5 wrong passwords, then the correct one | Login locked for 5 minutes |
| T6 | Protected page as guest | Open `/dashboard` while logged out | Redirected to login |
| T7 | CSRF | POST any form without token | HTTP 403 |
| T8 | Logout and Back button | Log out, press Back | Private page is not shown |
| T9 | Add vehicle | Valid data | Vehicle in list, flash message |
| T10 | Vehicle validation | Year 1800, negative mileage, empty fields | Errors, nothing saved |
| T11 | Duplicate registration (same user) | Add same registration number twice | Rejected; different user may use it |
| T12 | Delete vehicle | Delete with confirmation | Vehicle, its services and reminders removed (cascade) |
| T13 | Authorization (IDOR) | User B opens/edits/deletes user A's vehicle, service or reminder by URL | HTTP 404, data unchanged |
| T14 | Add service | Valid service with mileage higher than vehicle's | Saved; vehicle mileage increased |
| T15 | Lower mileage | Save a service with lower mileage | Vehicle mileage does not decrease |
| T16 | Future service date | Tomorrow's date | Rejected |
| T17 | Cost format | `1,500.50`, `abc`, `-5` | First accepted as 1500.50; others rejected |
| T18 | Reminder status | Due yesterday / today / in 7 days / in 8 days / in 30 days | Overdue / Due soon / Due soon / Upcoming / Upcoming |
| T19 | Complete and reopen reminder | Click Mark done, then Reopen | Status Completed, then back to previous status |
| T20 | Reminder category | Try category Repair or Other | Rejected (not a reminder category) |
| T21 | Dashboard | Open after adding data | Numbers, chart, upcoming list and recent services loaded from the API |
| T22 | API error handling | Stop the server or break the API, open dashboard | Error message with "Try again" button |
| T23 | Expense report | Select different years | Chart, vehicle and type tables update without page reload |
| T24 | XSS | Save `<script>alert(1)</script>` in name, brand, description | Shown as text, no script runs |
| T25 | SQL injection | `' OR '1'='1' --` in login and text fields | Treated as plain text, no effect |
| T26 | Profile and password | Change name and password | Name updates everywhere; old password stops working |
| T27 | Responsive layout | Resize to phone width | Sidebar becomes a menu, tables scroll, forms stack |
| T29 | Slideshow | Open the landing page and the dashboard and wait | Slide changes after about 5 seconds; pause, arrows and dots work |
| T30 | Own photos | Put a .jpg in `public/images/hero/` | Landing slideshow shows the photo instead of illustrations |
| T28 | Direct folder access | Open `/AutoCareHub/config/config.php` in the browser | 403 Forbidden |

## 13. Conclusion

AutoCareHub meets the project requirements: a working, secure, layered web application with authentication, three CRUD modules, calculated reminder status, expense analytics with charts, and a JSON API consumed through the Fetch API. The MVC structure keeps SQL, logic and HTML separate, which made the system easy to extend and test. The project shows practical use of PHP, MySQL, relational design, web security and asynchronous JavaScript.

## 14. Future Improvements

- Email or SMS notifications for due and overdue reminders.
- Reminders based on mileage as well as date.
- Pagination and search for long lists; export reports to PDF or CSV.
- Password reset by email and email verification.
- Login throttling stored in the database (per IP and per email) instead of per session.
- Upload of service receipts and vehicle photos.
- Integration with external vehicle information APIs.
- Recurring reminders (for example every 5,000 km or every 6 months).
- Multi-language interface (Bangla and English) and currency settings.

## 15. AI Usage Disclosure (edit to match your actual use and course policy)

AI tools (Claude) were used for supportive activities: planning the architecture, drafting code, writing test scripts, explaining concepts and drafting documentation. The student reviewed, ran, tested and can explain the submitted implementation. Use of AI is declared in accordance with the course policy and the teacher's approval.
