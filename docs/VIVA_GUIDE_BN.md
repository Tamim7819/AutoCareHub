# AutoCareHub: Viva ও Presentation গাইড (বাংলা)

এই গাইডে ব্যাখ্যা বাংলায়, আর প্রোগ্রামিং শব্দ (keyword) ইংরেজিতেই রাখা হয়েছে। Viva-র আগে প্রতিটি অংশ **নিজে কোড খুলে** পড়ো। শুধু মুখস্থ করলে চলবে না, কারণ শিক্ষক কোডের যেকোনো জায়গা খুলে জিজ্ঞেস করতে পারেন।

---

## ১. প্রজেক্ট এক নজরে

AutoCareHub একটি vehicle maintenance management সিস্টেম। ব্যবহারকারী account খুলে নিজের গাড়ি যোগ করে, প্রতিটি service-এর record রাখে (তারিখ, খরচ, mileage), maintenance reminder সেট করে, আর dashboard ও report-এ মোট খরচ ও chart দেখে।

- **Language/Tech:** Core PHP (OOP), MySQL (PDO), HTML5, CSS3, Vanilla JavaScript, Fetch API, Chart.js
- **Architecture:** MVC + Front Controller + আলাদা JSON API
- **Database:** `autocarehub_db`, ৫টি table: `users`, `cars`, `service_records`, `maintenance_reminders`, `service_types`
- **Pages:** Landing, Register, Login, Dashboard, My Vehicles, Add/Edit Vehicle, Vehicle Details, Service History, Add/Edit Service, Reminders, Expense Reports, Profile

---

## ২. MVC কীভাবে কাজ করে (এক request-এর যাত্রা)

ধরো ব্যবহারকারী `http://localhost/AutoCareHub/public/vehicles/3` খুলল।

1. **Apache + `public/.htaccess`:** `vehicles/3` নামে কোনো আসল file নেই, তাই rewrite rule request-টা `public/index.php`-তে পাঠায়। একেই বলে **Front Controller** (সব request একটি দরজা দিয়ে ঢোকে)।
2. **`app/bootstrap.php`:** config load করে, timezone (`Asia/Dhaka`) set করে, helper function ও autoloader চালু করে, security header পাঠায়, আর `Session::start()` করে।
3. **`routes/web.php`:** কোন URL কোন `Controller@action`-এ যাবে তার তালিকা। `Router` URL থেকে `/AutoCareHub/public` অংশ কেটে `/vehicles/3` পায়।
4. **`Router::dispatch()`:** regex দিয়ে মেলায়। `{id}` অংশ `([0-9]+)` হয়ে যায়, তাই শুধু সংখ্যা মেলে। মিলে গেলে `VehicleController::show(3)` চালায়।
5. **Controller:** `requireAuth()` দিয়ে login আছে কিনা দেখে, Model থেকে data আনে।
6. **Model (`Vehicle::findForUser`):** SQL চালায়: `WHERE id = ? AND user_id = ?`। গাড়ি অন্য কারো হলে `null` আসে, আর controller **404** দেখায়।
7. **View:** `view()` function `extract()` দিয়ে array-কে variable বানায়, `ob_start()` দিয়ে view-এর HTML একটি string-এ ধরে, তারপর layout-এর ভেতরে বসিয়ে browser-এ পাঠায়।

**সহজ কথায়:** Model = database-এর সাথে কথা বলে। View = HTML দেখায়। Controller = মাঝখানে বসে সিদ্ধান্ত নেয়।

---

## ৩. প্রতিটি ফাইল কী কাজ করে

### Root ও config

| File | কাজ |
|---|---|
| `public/index.php` | Web page-এর Front Controller। Bootstrap load করে, Router চালায়, error হলে 500 page দেখায়। |
| `api/index.php` | JSON API-র Front Controller। একই bootstrap ও Router ব্যবহার করে, কিন্তু সবসময় JSON উত্তর দেয় (error হলেও)। |
| `app/bootstrap.php` | দুই entry point-এর common শুরুর কোড: config, error setting, autoloader, security header, session। |
| `config/config.php` | DB user/password, `BASE_URL`, `API_URL`, `APP_DEBUG`। Git-এ যায় না। |
| `config/config.example.php` | Config-এর নমুনা (password ছাড়া), Git-এ যায়। |
| `database/autocarehub_db.sql` | Database ও ৫টি table তৈরির SQL এবং service type-এর ৭টি reference row। |
| `routes/web.php`, `routes/api.php` | URL → `Controller@action` তালিকা। |
| `.htaccess` (`app`, `config`, `database`, `routes`) | `Require all denied`: browser থেকে সরাসরি এই folder-এর file খোলা যায় না। |
| `public/.htaccess`, `api/.htaccess` | আসল file না হলে `index.php`-তে পাঠায় (pretty URL)। |

### `app/core`: সবার সাধারণ class

| File | কাজ |
|---|---|
| `Router.php` | URL + method দেখে সঠিক controller চালায়। না পেলে 404, method ভুল হলে 405। `onError` hook দিয়ে API JSON error দিতে পারে। |
| `Database.php` | **Singleton**: পুরো request-এ একটি PDO connection। Error হলে password লুকিয়ে সাধারণ বার্তা দেয়। |
| `Controller.php` | সব controller-এর parent। `view()`, `redirect()`, `abort()`, `requireAuth()`, `requireGuest()`, `verifyCsrf()`। |
| `Model.php` | সব model-এর parent, `$this->db` দেয়। |
| `Session.php` | নিরাপদ session শুরু (HttpOnly, SameSite, strict mode), idle timeout, flash message। |
| `Csrf.php` | CSRF token বানানো ও যাচাই (`random_bytes`, `hash_equals`)। |
| `Auth.php` | `login()` (session ID regenerate সহ), `logout()`, `check()`, `id()`, `name()`। |
| `helpers.php` | `e()` (escape), `url()`, `asset()`, `icon()`, `valid_date()`, `reminder_status()`, `money()` ইত্যাদি। |

### `app/models`: শুধু SQL

| File | কাজ |
|---|---|
| `User.php` | email দিয়ে user খোঁজা, তৈরি, profile ও password hash update। |
| `Vehicle.php` | গাড়ির CRUD, প্রতি গাড়ির service সংখ্যা ও মোট খরচ, `raiseMileage()`। প্রতিটি query-তে `user_id` আছে। |
| `ServiceRecord.php` | Service record CRUD। মালিকানা `cars` table দিয়ে যাচাই হয়। |
| `Reminder.php` | Reminder CRUD, status অনুযায়ী filter, প্রতি status-এ কয়টি আছে (`counts()`), complete/reopen। |
| `ServiceType.php` | Dropdown-এর service type তালিকা। |
| `Report.php` | Dashboard ও report-এর aggregate query: মোট, মাসওয়ারি, গাড়িওয়ারি, type-ওয়ারি। |

### `app/controllers`: logic ও validation

| File | কাজ |
|---|---|
| `AuthController.php` | Register, login, logout, brute-force lock। |
| `VehicleController.php` | গাড়ির CRUD ও validation। |
| `ServiceController.php` | Service CRUD, mileage sync, filter। |
| `ReminderController.php` | Reminder CRUD, complete/reopen। |
| `DashboardController.php`, `ReportController.php` | শুধু "খোলস" page দেয়। Data আসে JavaScript দিয়ে API থেকে। |
| `ProfileController.php` | Name/phone update, password change। |
| `ApiController.php` | JSON endpoint: dashboard, vehicles, services, reminders, expenses। |
| `HomeController.php`, `ErrorController.php` | Landing page, `/status` (শুধু debug mode-এ), error page। |

### `app/views` ও `public`

| File | কাজ |
|---|---|
| `views/layouts/public.php`, `app.php` | Public page ও sidebar সহ app page-এর কাঠামো। |
| `views/auth`, `vehicles`, `services`, `reminders`, `reports`, `profile`, `dashboard` | প্রতিটি page-এর HTML। সব output `e()` দিয়ে escape করা। |
| `public/css/app.css` | পুরো design (navy + white theme, responsive)। |
| `public/js/app.js` | Mobile sidebar toggle, delete-এর আগে confirm। |
| `public/js/api.js` | `Api.get()` (Fetch API), error message, format helper, Chart.js wrapper। |
| `public/js/dashboard.js`, `reports.js` | API থেকে data এনে DOM ও chart আঁকে। `dashboard.js` গাড়ির slideshow-ও বানায়। |
| `public/js/slideshow.js` | ৫ সেকেন্ড পর পর slide বদলানোর কোড (pause, prev/next, dots সহ)। |
| `public/images/cars/*.svg` | গাড়ির illustration (৬ ধরন × ৬ রঙ)। |
| `public/images/hero/` | নিজের ছবি রাখার ফোল্ডার (landing page-এর জন্য)। |
| `public/js/vendor/chart.umd.min.js` | Chart.js 4 (MIT license), local file, তাই internet ছাড়াও চলে। |

---

## ৪. গুরুত্বপূর্ণ PHP function ও কোড ব্যাখ্যা

| Code | কী করে ও কেন |
|---|---|
| `password_hash($p, PASSWORD_DEFAULT)` | Password-কে bcrypt hash করে। প্রতিবার আলাদা random salt থাকে, আর ইচ্ছাকৃতভাবে ধীর, তাই brute force কঠিন। Hash থেকে আসল password ফেরত পাওয়া যায় না। |
| `password_verify($input, $hash)` | Input-কে hash করে মেলায়। Plain password কখনো database-এ থাকে না। |
| `password_needs_rehash()` | Login-এর সময় hash পুরনো algorithm/cost-এর হলে নতুন করে save করে। |
| `htmlspecialchars()` → `e()` | `<script>` কে `&lt;script&gt;` বানায়, তাই XSS হয় না। |
| `$pdo->prepare()` + `execute([...])` | SQL ও data আলাদা পাঠায়। `' OR '1'='1` তখন শুধু একটি text। |
| `PDO::ATTR_EMULATE_PREPARES => false` | PHP নিজে string জোড়া লাগায় না, MySQL server নিজেই prepared statement চালায়। |
| `session_regenerate_id(true)` | Login-এর পর নতুন session ID দেয়, ফলে session fixation attack কাজ করে না। |
| `random_bytes(32)` + `bin2hex()` | অনুমান-অযোগ্য CSRF token। |
| `hash_equals()` | Token তুলনা, timing attack থেকে নিরাপদ। |
| `extract($data)` | `['title' => 'X']` কে `$title` variable বানায়, view-এ সরাসরি ব্যবহার করা যায়। |
| `ob_start()` / `ob_get_clean()` | View-এর output একটি string-এ ধরে, যাতে layout-এর ভেতরে বসানো যায়। |
| `preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[0-9]+)', $path)` | Route-এর `{id}` কে regex-এ বদলায়। শুধু সংখ্যা মিলে। |
| `match` expression (`Reminder::statusCondition`) | Status অনুযায়ী SQL শর্ত বেছে নেয়। |
| `DateTime::createFromFormat` (`valid_date`) | `2020-02-31`-এর মতো ভুয়া তারিখ ধরে। |
| `json_encode()` | PHP array → JSON। |
| `header('Location: ...'); exit;` | Redirect। `exit` না দিলে নিচের কোড চলতে থাকে। |
| `ctype_digit()` | String শুধু অঙ্ক কিনা দেখে (ID ও mileage যাচাই)। |

---

## ৫. SQL query ব্যাখ্যা

**১) গাড়ির তালিকা, service সংখ্যা ও মোট খরচসহ**
```sql
SELECT c.*, COUNT(s.id) AS service_count, COALESCE(SUM(s.cost), 0) AS total_cost
FROM cars c LEFT JOIN service_records s ON s.car_id = c.id
WHERE c.user_id = ? GROUP BY c.id
```
- `LEFT JOIN`: কোনো service না থাকলেও গাড়ি তালিকায় আসে। `INNER JOIN` হলে আসত না।
- `COUNT(s.id)` NULL গোনে না, তাই service না থাকলে ০।
- `COALESCE(SUM(...), 0)`: যোগফল NULL হলে ০ দেয়।

**২) মালিকানা যাচাই subquery দিয়ে (service-এর নিজের `user_id` নেই)**
```sql
UPDATE service_records SET ... WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)
```
Record-টি তখনই বদলায় যখন তার গাড়ি এই user-এর। অন্যের হলে ০ row বদলায়।

**৩) মাসওয়ারি খরচ**
```sql
SELECT DATE_FORMAT(s.service_date, '%Y-%m') AS ym, SUM(s.cost) AS total
FROM service_records s JOIN cars c ON c.id = s.car_id
WHERE c.user_id = ? AND s.service_date >= ? AND s.service_date <= ? GROUP BY ym
```
`GROUP BY ym` মাস অনুযায়ী ভাগ করে যোগ করে। যে মাসে service নেই সে মাস result-এ থাকে না, তাই PHP-তে ০ বসানো হয়।

**৪) Reminder status গণনা**
```sql
SUM(r.is_completed = 0 AND r.due_date < ?)   -- overdue
```
MySQL-এ শর্ত true হলে ১, false হলে ০, তাই `SUM` দিয়ে গোনা যায়।

**৫) `ON DELETE CASCADE`:** গাড়ি delete করলে তার service ও reminder আপনাআপনি মুছে যায়। PHP-তে আলাদা করে মোছার দরকার নেই, আর পুরোটা একটি operation-এ হয়।

---

## ৬. Database relationship

```
users 1 ───< cars 1 ───< service_records >─── 1 service_types
                   └───< maintenance_reminders >─── 1 service_types
```
- সব relationship **One-to-Many**, foreign key দিয়ে যুক্ত।
- `UNIQUE (user_id, registration_number)`: একই user একই registration দুবার দিতে পারে না, কিন্তু আলাদা user পারে (গাড়ি বিক্রি হলে নতুন মালিক ব্যবহার করতে পারে)।
- `service_types` ব্যবহৃত হলে delete করা যায় না (`ON DELETE RESTRICT`)।
- Reminder status **database-এ save করা হয় না**। প্রতিবার `due_date` ও `is_completed` থেকে হিসাব হয়। Save করলে আজ "Upcoming" কাল "Overdue" হয়ে যেত, কিন্তু database-এ পুরনো মান থেকে যেত।

---

## ৭. Fetch API কীভাবে PHP API-র সাথে কথা বলে

Dashboard page-এর HTML-এ শুধু ফাঁকা কাঠামো ও "Loading…" থাকে। তারপর:

1. `dashboard.js` চালু হয়ে `Api.get('/dashboard')` ডাকে।
2. `api.js` এর ভেতরে `fetch('/AutoCareHub/api/dashboard', { credentials: 'same-origin' })` যায়। `credentials: 'same-origin'` মানে session cookie সাথে যায়।
3. `api/index.php` একই session দেখে user চেনে, `ApiController::dashboard()` চালায়, Model থেকে data এনে `json_encode` করে পাঠায়:
   `{"success": true, "data": {"stats": {...}, "monthly_expenses": {...}, ...}}`
4. JavaScript `res.json()` দিয়ে পড়ে। `success` false বা status 401/500 হলে error ধরে।
5. DOM-এ বসানো হয় **`textContent`** দিয়ে (`innerHTML` না), তাই server থেকে আসা data-র ভেতরে `<script>` থাকলেও চলবে না।
6. Chart.js দিয়ে বার chart আঁকা হয়।

**Error handling:** network না থাকলে "Could not reach the server" দেখায়। API 500 দিলে সার্ভারের বার্তা দেখায়। দুই ক্ষেত্রেই **Try again** button আছে। Session শেষ হলে (401) login page-এ পাঠায়।

**কেন আলাদা API?** Page না reload করে data আনা যায়, আর একই API ভবিষ্যতে mobile app-ও ব্যবহার করতে পারবে।

API-র নিয়ম: শুধু GET, login লাগে, guest পেলে redirect না করে **401 JSON** দেয় (API HTML page পাঠায় না)।

---

## ৭.১ Slideshow (৫ সেকেন্ড পর পর গাড়ি বদলায়) কীভাবে কাজ করে

- `public/js/slideshow.js` একটি `Slideshow` function। প্রতিটি slide-এ `data-slide` attribute থাকে।
- `setInterval(function () { show(index + 1); }, 5000)` প্রতি ৫০০০ মিলিসেকেন্ডে পরের slide দেখায়। `show()` শুধু বর্তমান slide-এ `active` class বসায় আর বাকিগুলো থেকে সরায়। CSS `opacity` transition দিয়ে fade হয়, আর গাড়ির ছবি `transform` দিয়ে বাঁ দিক থেকে "চালিয়ে আসে"।
- **Landing page:** slide গুলো PHP দিয়ে HTML-এ লেখা। **Dashboard:** `dashboard.js` API থেকে `vehicles` array পেয়ে প্রতিটি গাড়ির জন্য slide বানায়, তারপর `new Slideshow(...)` চালায়।
- ভালো অভ্যাস: মাউস বা keyboard focus ভেতরে থাকলে থামে, ট্যাব লুকানো থাকলে (`document.hidden`) থামে, pause বাটন আছে, আর `prefers-reduced-motion` থাকলে নিজে নিজে চলে না।
- গাড়ির ছবি `public/images/cars` ফোল্ডারে SVG ফাইল (৬ ধরন × ৬ রঙ)। গাড়ির রং নির্ধারিত হয় `id % 6` দিয়ে, তাই একই গাড়ি সবসময় একই রঙের থাকে। `vehicle_image()` helper ছবির URL বানায়।
- নিজের ছবি দিতে চাইলে `public/images/hero` ফোল্ডারে `.jpg/.png/.webp` রাখলেই landing page সেগুলো ব্যবহার করে। ফাইলের নাম regex দিয়ে যাচাই হয় (hidden ও `.php` ফাইল বাদ), তাই বিপজ্জনক ফাইল যুক্ত হয় না।

---

## ৮. Authentication ও session

**Register:** CSRF যাচাই → name/email/password validate (email ছোট হাতের করা হয়, password ৮-৭২ অক্ষর) → email আছে কিনা দেখা → `password_hash` → `Auth::login()` → dashboard।
**Login:** email দিয়ে user খোঁজা → `password_verify` → ভুল হলে সবসময় একই বার্তা "Invalid email or password." → ঠিক হলে `session_regenerate_id(true)` ও session-এ `user_id`, `user_name`।
**কেন একই বার্তা?** আলাদা বার্তা দিলে আক্রমণকারী জানতে পারে কোন email registered (user enumeration)। Email না থাকলেও একটি dummy hash-এর সাথে `password_verify` চালানো হয়, যাতে response time একই থাকে।
**Brute force:** ৫ বার ভুল হলে ৫ মিনিট login বন্ধ (session-ভিত্তিক)। সীমাবদ্ধতা: কেউ cookie মুছে আবার চেষ্টা করতে পারে। Production-এ database বা IP দিয়ে করা উচিত।
**Logout:** POST + CSRF token, session ফাঁকা করে destroy করে cookie মুছে ফেলে।
**Protected page:** `requireAuth()` session-এ `user_id` না পেলে `/login`-এ পাঠায়, আর `Cache-Control: no-store` দেয় যাতে logout-এর পর Back চাপলে private page না দেখায়।
**Idle timeout:** ২ ঘণ্টা কিছু না করলে session শেষ।

---

## ৯. Security: কোন আক্রমণ থেকে কীভাবে বাঁচা

| আক্রমণ | কী | আমি কীভাবে ঠেকিয়েছি |
|---|---|---|
| **SQL Injection** | Input দিয়ে SQL বদলে ফেলা | সব query prepared statement। |
| **XSS** | Page-এ ক্ষতিকর script ঢোকানো | সব output `e()` দিয়ে, JS-এ `textContent`, আর CSP header (`default-src 'self'`) যা বাইরের/inline script আটকায়। |
| **CSRF** | অন্য site থেকে তোমার login দিয়ে form submit করানো | প্রতিটি POST form-এ গোপন token। Delete ও logout শুধু POST। |
| **IDOR** | URL-এর ID বদলে অন্যের data দেখা | প্রতিটি query-তে `user_id` শর্ত, না মিললে 404। Form-এর `car_id`-ও server-এ আবার যাচাই। |
| **Session Fixation** | আগে থেকে জানা session ID চাপিয়ে দেওয়া | Login ও password বদলে `session_regenerate_id(true)`। |
| **Session চুরি** | Cookie পড়ে নেওয়া | `HttpOnly` (JS পড়তে পারে না), `SameSite=Lax`, strict mode। |
| **Clickjacking** | Site-কে অদৃশ্য iframe-এ ঢোকানো | `X-Frame-Options: DENY`, CSP `frame-ancestors 'none'`। |
| **User Enumeration** | কোন email registered জানা | একই error বার্তা + dummy hash। |
| **Information leak** | Error-এ password/path ফাঁস | Error log-এ যায়, user সাধারণ বার্তা দেখে। `APP_DEBUG` true হলেই বিস্তারিত। |
| **Open Redirect** | Redirect-এর মাধ্যমে ক্ষতিকর site-এ পাঠানো | `from` মান whitelist করা (`vehicle` বা list)। |
| **File exposure** | `config.php` ব্রাউজারে খোলা | `.htaccess` দিয়ে folder বন্ধ, আর `config.php` Git-এ যায় না। |

**404, 403 নয় কেন?** অন্যের গাড়ির ID-তে 403 দিলে আক্রমণকারী বুঝে যায় ওই ID-তে গাড়ি আছে। 404 দিলে "আছে" আর "নেই" একই দেখায়।

---

## ১০. Presentation demo স্ক্রিপ্ট (প্রায় ৮-১০ মিনিট)

1. Landing page দেখাও, তারপর **Register** (ইচ্ছা করে ভুল data দিয়ে error দেখাও, তারপর ঠিক data)।
2. phpMyAdmin-এ `users` table: `password_hash` দেখাও (`$2y$10$...`), বলো plain password নেই।
3. **Add vehicle** (Toyota Axio)। List-এ number plate দেখাও। একই registration আবার দিয়ে error দেখাও।
4. গাড়ির page থেকে **Add service record** (খরচ ও mileage সহ)। দেখাও গাড়ির mileage বেড়ে গেছে।
5. **Add reminder**: একটি গতকালের (Overdue), একটি ৫ দিন পরের (Due soon), একটি ৩০ দিন পরের (Upcoming)। Badge-এর রং দেখাও।
6. **Mark done** দেখাও, তারপর Reminders page-এ status tab ও filter।
7. **Dashboard:** সংখ্যা, chart ও list। বলো এগুলো Fetch API দিয়ে `/api/dashboard` থেকে আসছে। Browser DevTools → Network ট্যাবে `dashboard` request ও JSON response দেখাও।
8. **Expense Reports:** year বদলাও, page reload ছাড়া chart বদলায়।
9. **Security demo:** দুটি account বানিয়ে account B দিয়ে A-র গাড়ির URL (`/vehicles/1`) খোলো → 404। Browser-এ `config/config.php` খোলো → 403।
10. Logout করে **Back** চাপো, private page আসে না।
11. কোড দেখাও: `Router.php`, `VehicleController::show`, `Vehicle::findForUser`, `Csrf.php`।

---

## ১১. সম্ভাব্য Viva প্রশ্ন ও উত্তর

**১. MVC কী? তোমার প্রজেক্টে কোথায় কী?**
Model = database query (`app/models`), View = HTML (`app/views`), Controller = request নিয়ে validate করে model ডাকে ও view বেছে নেয় (`app/controllers`)। এতে কোড আলাদা থাকে, বদলানো ও test করা সহজ।

**২. Front Controller কী?**
সব request একটি file (`public/index.php`) দিয়ে ঢোকে। এতে session, config, error handling একই জায়গায় হয়।

**৩. Router কীভাবে কাজ করে?**
Route তালিকা রাখে (method + path pattern → `Controller@action`)। `{id}` regex-এ বদলে যায়। Request এলে মিলিয়ে controller চালায়। না মিললে 404, path মিলে method না মিললে 405।

**৪. PDO কেন, mysqli কেন নয়?**
PDO অনেক database সমর্থন করে, prepared statement সহজ, আর error exception হিসেবে আসে (`ERRMODE_EXCEPTION`)।

**৫. Prepared statement কী, SQL injection কীভাবে ঠেকায়?**
SQL structure আগে server-কে পাঠানো হয়, data আলাদা পাঠানো হয়। তাই data কখনো SQL command হিসেবে চলে না।

**৬. `ATTR_EMULATE_PREPARES => false` কেন?**
সত্যিকারের server-side prepared statement ব্যবহার হয়। PHP নিজে string জোড়া লাগালে ভুলের সুযোগ থাকে।

**৭. XSS কী, কীভাবে ঠেকিয়েছ?**
আক্রমণকারী page-এ script ঢোকায়। আমি output-এ `htmlspecialchars` (`e()`), JavaScript-এ `textContent`, আর CSP header ব্যবহার করেছি।

**৮. CSRF কী?**
ব্যবহারকারী login থাকা অবস্থায় অন্য site তার browser দিয়ে আমার site-এ গোপনে request পাঠায়। আমি প্রতিটি form-এ random token রাখি ও server-এ মেলাই। অন্য site token জানে না।

**৯. `hash_equals` কেন, `==` নয় কেন?**
`==` প্রথম অমিল অক্ষরে থেমে যায়, সময়ের পার্থক্য থেকে অনুমান করা সম্ভব (timing attack)। `hash_equals` সবসময় একই সময় নেয়।

**১০. IDOR কী?**
অন্যের object-এর ID জেনে তার data দেখা বা বদলানো। প্রতিটি query-তে `user_id` শর্ত দিয়ে ঠেকিয়েছি।

**১১. Session কী? Cookie-র সাথে পার্থক্য?**
Session-এর data server-এ থাকে, browser-এ থাকে শুধু session ID (cookie)। Cookie-তে সব data browser-এ থাকে, তাই নিরাপত্তা কম।

**১২. Session fixation কী?**
আক্রমণকারী আগে থেকে জানা session ID victim-কে ধরিয়ে দেয়। Victim login করলে সেই ID দিয়ে আক্রমণকারীও ঢুকতে পারে। Login-এ `session_regenerate_id(true)` দিলে ID বদলে যায়।

**১৩. `HttpOnly` ও `SameSite` কী?**
`HttpOnly`: JavaScript cookie পড়তে পারে না (XSS দিয়ে চুরি কঠিন)। `SameSite=Lax`: অন্য site থেকে আসা request-এ cookie যায় না (CSRF কমে)।

**১৪. Password hash কেন, encrypt নয় কেন?**
Encrypt করলে key দিয়ে আসল password ফেরত পাওয়া যায়। Hash একমুখী। Database চুরি হলেও আসল password জানা যায় না।

**১৫. bcrypt কেন, md5/sha1 নয় কেন?**
md5/sha1 অনেক দ্রুত, কোটি কোটি চেষ্টা সেকেন্ডে সম্ভব, salt-ও নেই। bcrypt ধীর এবং প্রতিবার আলাদা salt ব্যবহার করে।

**১৬. `LEFT JOIN` আর `INNER JOIN`-এর পার্থক্য?**
`INNER JOIN` শুধু দুই table-এ মিলে যাওয়া row আনে। `LEFT JOIN` বাম table-এর সব row আনে, ডানে না মিললে NULL। তাই service ছাড়া গাড়িও তালিকায় আসে।

**১৭. `GROUP BY` কেন?**
Group অনুযায়ী `COUNT`/`SUM` করতে, যেমন প্রতি গাড়ির মোট খরচ।

**১৮. `FLOAT` না `DECIMAL`?**
`FLOAT` আনুমানিক (0.1 + 0.2 = 0.30000000000000004), `DECIMAL` সঠিক। টাকার জন্য `DECIMAL(10,2)`।

**১৯. Foreign key ও `ON DELETE CASCADE` কেন?**
Foreign key ভুয়া parent-এর child ঢোকাতে দেয় না (referential integrity)। `CASCADE` parent মুছলে child-ও মুছে দেয়, তাই পড়ে থাকা (orphan) data থাকে না।

**২০. Reminder status database-এ রাখোনি কেন?**
এটি তারিখের উপর নির্ভর করে, প্রতিদিন বদলায়। Save করলে পুরনো হয়ে যেত। তাই `due_date` ও `is_completed` থেকে প্রতিবার হিসাব করি। Overdue = আজকের আগে, Due soon = আজ থেকে ৭ দিনের মধ্যে, Upcoming = তার পরে।

**২১. Registration number global unique নয় কেন?**
গাড়ি বিক্রি হলে নতুন মালিক একই number দিয়ে add করতে চাইবে। তাই `UNIQUE (user_id, registration_number)`।

**২২. Fetch API কী, কেন ব্যবহার করেছ?**
Browser-এর built-in function, page reload ছাড়া server-এর সাথে কথা বলে (asynchronous)। Dashboard ও report-এ ব্যবহার করেছি, তাই page দ্রুত খোলে আর data আলাদাভাবে লোড হয়।

**২৩. API-তে 401 কেন, redirect কেন নয়?**
API-র client হলো JavaScript বা অন্য program। তারা HTML login page বুঝবে না। তাই JSON-এ "Please log in." ও status 401 দিই, আর JavaScript সেটা দেখে login page-এ নিয়ে যায়।

**২৪. JSON API-র response ফরম্যাট কী?**
`{"success": true, "data": ...}` বা `{"success": false, "error": "..."}`। সব endpoint একই ধাঁচে।

**২৫. `textContent` আর `innerHTML`-এর পার্থক্য?**
`innerHTML` string-কে HTML হিসেবে parse করে (script চলতে পারে)। `textContent` শুধু text হিসেবে বসায়। তাই নিরাপদ।

**২৬. CSP কী?**
Content-Security-Policy header: browser-কে বলে কোন উৎস থেকে script/style লোড করা যাবে। আমার `default-src 'self'`, মানে শুধু নিজের site থেকে। তাই inline বা বাইরের ক্ষতিকর script চলে না।

**২৭. 404 কেন, অন্যের data-র জন্য 403 নয় কেন?**
403 দিলে বোঝা যায় ওই ID-তে data আছে। 404 দিলে আছে/নেই একই দেখায়।

**২৮. Login-এ একই error বার্তা কেন?**
User enumeration ঠেকাতে। কোন email registered তা যেন কেউ জানতে না পারে।

**২৯. Delete কেন POST?**
GET link অন্য site `<img>` দিয়ে চালিয়ে দিতে পারে, crawler-ও follow করতে পারে। POST + CSRF token হলে শুধু আমার form থেকেই হয়।

**৩০. Singleton কী?**
একটি class-এর একটিই object। `Database::connection()` বারবার নতুন connection খোলে না।

**৩১. `extract()` ও `ob_start()` কেন?**
`extract()` array-কে variable বানায় যাতে view-এ `$title` লেখা যায়। `ob_start()` view-এর output ধরে রাখে যাতে layout-এর ভেতরে বসানো যায়।

**৩২. Timezone কেন সেট করেছ?**
XAMPP-এর ডিফল্ট timezone অন্য (Europe/Berlin)। ঢাকার রাতে server-এ তারিখ আগের দিন থাকতে পারে, তখন "আজকের service" ভুলভাবে "ভবিষ্যৎ" ধরা পড়ত। তাই `Asia/Dhaka` সেট করেছি।

**৩৩. Service-এর mileage বেশি হলে গাড়ির mileage বাড়াও কেন?**
৫২,০০০ কিমিতে service হলে গাড়ি অন্তত ৫২,০০০ কিমি চলেছে। SQL-এ `current_mileage < ?` শর্ত আছে, তাই mileage কখনো কমে না।

**৩৪. Chart.js কেন local file?**
Internet না থাকলেও (যেমন viva-র ঘরে) chart কাজ করবে। CDN-এর উপর নির্ভর করতে হয় না।

**৩৫. তোমার প্রজেক্টের সীমাবদ্ধতা কী?**
Pagination ও search নেই। Email notification নেই। Password reset নেই। Brute-force lock শুধু session-ভিত্তিক। Mileage-ভিত্তিক reminder নেই। এগুলো Future Improvements-এ লেখা আছে।

**৩৬. ৫ সেকেন্ড পর পর slide কীভাবে বদলায়?**
`setInterval` প্রতি ৫০০০ ms-এ `show(index + 1)` ডাকে। `show()` বর্তমান slide-এ `active` class দেয় আর CSS transition দিয়ে fade হয়। মাউস ভেতরে এলে `clearInterval` দিয়ে থামে, বের হলে আবার শুরু হয়। Pause বাটন আছে, আর reduced-motion চাইলে নিজে নিজে চলে না।

**৩৭. গাড়ির ছবি কোথা থেকে এসেছে?**
নিজে বানানো SVG illustration (`public/images/cars`)। Copyright সমস্যা নেই, ফাইল ছোট (৪-৬ KB), যেকোনো আকারে স্পষ্ট। গাড়ির ধরন অনুযায়ী ছবি আর `id % 6` দিয়ে রং বাছা হয়। নিজের ছবি `public/images/hero` ফোল্ডারে রাখলে landing page সেগুলো দেখায়।

**৩৮. AI ব্যবহার করেছ কি? কী বুঝেছ?**
সৎভাবে বলো কোন অংশে সাহায্য নিয়েছ (disclosure-এ যা লিখেছ তাই)। এরপর দেখাও তুমি request-এর যাত্রা, security ও SQL ব্যাখ্যা করতে পারো। এই গাইডের ২, ৫, ৭, ৮, ৯ অংশ ভালো করে পড়ো।

---

## ১২. প্রস্তুতির চেকলিস্ট

- [ ] নিজের computer-এ প্রজেক্ট চালিয়ে প্রতিটি page ও feature একবার করে ব্যবহার করেছি।
- [ ] `Router.php`, `Controller.php`, `VehicleController.php`, `Vehicle.php`, `Csrf.php`, `Auth.php`, `dashboard.js` খুলে লাইন ধরে পড়েছি।
- [ ] একটি request-এর পুরো যাত্রা (অংশ ২) না দেখে বলতে পারি।
- [ ] সব security আক্রমণের নাম ও প্রতিকার (অংশ ৯) বলতে পারি।
- [ ] SQL query ৫টি (অংশ ৫) ব্যাখ্যা করতে পারি।
- [ ] ER diagram দেখে relationship বোঝাতে পারি (`docs/er-diagram.png`)।
- [ ] Demo স্ক্রিপ্ট (অংশ ১০) একবার অনুশীলন করেছি এবং দুটি account নিয়ে security demo ঠিকমতো চলে।
- [ ] AI usage disclosure ও teacher approval ঠিক করে রেখেছি।
- [ ] GitHub-এ প্রজেক্ট upload করেছি (`config/config.php` ছাড়া)।
