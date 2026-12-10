<?php
/** Small global helper functions used in views and controllers. */

/** Escape output (XSS protection). Use in every view: <?= e($value) ?> */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build a URL inside the app: url('/vehicles') */
function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/** URL of a file in public/: asset('css/app.css') */
function asset(string $path): string
{
    return url($path);
}

/** URL of the JSON API folder: api_url('index.php?endpoint=stats') */
function api_url(string $path = ''): string
{
    return rtrim(API_URL, '/') . '/' . ltrim($path, '/');
}

/** Current route path, e.g. "/vehicles/3". Set by the Router. */
function current_path(): string
{
    return Router::$current;
}

/** First letter of a name, uppercase (works with or without the mbstring extension). */
function initial(?string $name): string
{
    $name = trim((string) $name);
    if ($name === '') {
        return 'G';
    }
    return function_exists('mb_substr') ? mb_strtoupper(mb_substr($name, 0, 1)) : strtoupper(substr($name, 0, 1));
}

/** Character count / uppercase that also work for Bangla text and without mbstring. */
function str_len(string $s): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($s);
    }
    return count(preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: []);   // counts characters, not bytes
}

function str_upper(string $s): string
{
    return function_exists('mb_strtoupper') ? mb_strtoupper($s) : strtoupper($s);
}

/** True only for a real calendar date written as YYYY-MM-DD (rejects 2020-02-31). */
function valid_date(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

/** Days between today and a date (negative = in the past). */
function days_until(string $date): int
{
    return (int) (new DateTime('today'))->diff(new DateTime($date))->format('%r%a');
}

function reminder_soon_days(): int
{
    return defined('REMINDER_DUE_SOON_DAYS') ? (int) REMINDER_DUE_SOON_DAYS : 7;
}

/**
 * Reminder status is calculated, never stored:
 *   completed | overdue (due before today) | due-soon (today .. today+N days) | upcoming (later)
 * Returns [key, label].
 */
function reminder_status(string $dueDate, bool $completed): array
{
    if ($completed) {
        return ['completed', 'Completed'];
    }
    $days = days_until($dueDate);
    if ($days < 0)                          { return ['overdue', 'Overdue']; }
    if ($days <= reminder_soon_days())      { return ['due-soon', 'Due soon']; }
    return ['upcoming', 'Upcoming'];
}

/** Human text such as "in 3 days", "due today", "5 days overdue". */
function reminder_due_text(string $dueDate, bool $completed): string
{
    if ($completed) {
        return '';
    }
    $d = days_until($dueDate);
    if ($d === 0) { return 'due today'; }
    if ($d === 1) { return 'due tomorrow'; }
    return $d > 0 ? "in $d days" : abs($d) . ' day' . (abs($d) === 1 ? '' : 's') . ' overdue';
}

/** Illustration file for a vehicle type (the "Other" type uses the sedan drawing). */
function car_type_slug(string $type): string
{
    $slug = strtolower($type);
    return in_array($slug, ['sedan', 'hatchback', 'suv', 'microbus', 'pickup', 'motorcycle'], true) ? $slug : 'sedan';
}

/** Every vehicle gets a stable colour from its id, so the same car always looks the same. */
function car_color(int $id): string
{
    static $colors = ['blue', 'red', 'amber', 'green', 'graphite', 'silver'];
    return $colors[$id % count($colors)];
}

/** URL of the illustration of a vehicle: /images/cars/sedan-blue.svg */
function vehicle_image(string $type, int $id): string
{
    return asset('images/cars/' . car_type_slug($type) . '-' . car_color($id) . '.svg');
}

/** Background class for a banner: scene-1 ... scene-6. */
function scene_class(int $n): string
{
    return 'scene-' . ((abs($n) % 6) + 1);
}

function money($value): string
{
    return number_format((float) $value, 2);
}

/** Inline SVG icon, so no image files or icon fonts are needed. */
function icon(string $name, int $size = 20): string
{
    static $paths = [
        'gauge'     => '<path d="M4 17a8 8 0 1 1 16 0"/><path d="M12 17l4-5"/>',
        'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'car'       => '<path d="M3 13l2-6a2 2 0 0 1 2-1.5h10a2 2 0 0 1 2 1.5l2 6v5h-3v-2H6v2H3z"/><circle cx="7.5" cy="13.5" r="1"/><circle cx="16.5" cy="13.5" r="1"/>',
        'wrench'    => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.7 2.7-2.4-.6-.6-2.4z"/>',
        'bell'      => '<path d="M18 16v-5a6 6 0 1 0-12 0v5l-2 2h16z"/><path d="M10 21a2 2 0 0 0 4 0"/>',
        'chart'     => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
        'menu'      => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'shield'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        'check'     => '<path d="M5 12l5 5 9-10"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'edit'      => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
        'trash'     => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'eye'       => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    ];
    $inner = $paths[$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" '
         . 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . $inner . '</svg>';
}
