<?php
/**
 * JSON API (GET only, login required). Every response looks like
 *   {"success": true,  "data": ...}   or   {"success": false, "error": "message"}
 */
class ApiController extends Controller
{
    public static function fail(string $message, int $status): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function ok(array $data): never
    {
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        exit;
    }

    /** APIs answer 401 JSON instead of redirecting to the login page. */
    private function auth(): int
    {
        if (!Auth::check()) {
            self::fail('Please log in.', 401);
        }
        return Auth::id();
    }

    // ---------------------------------------------------------------- GET /dashboard
    public function dashboard(): void
    {
        $uid     = $this->auth();
        $report  = new Report();
        $totals  = $report->totals($uid);
        $counts  = (new Reminder())->counts($uid);

        // last 6 months including this one
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = new DateTime('first day of this month -' . $i . ' months');
        }
        $series = $report->monthly($uid, $months[0]->format('Y-m-01'), date('Y-m-t'));

        // open reminders, soonest first: the first one of each vehicle is its "next reminder"
        $open = (new Reminder())->listForUser($uid, null, null, true);
        $next = [];
        foreach ($open as $r) {
            $next[(int) $r['car_id']] ??= $this->reminderRow($r);
        }
        $vehicles = array_map(
            fn($v) => $this->vehicleRow($v) + ['next_reminder' => $next[(int) $v['id']] ?? null],
            (new Vehicle())->allForUser($uid)
        );

        $this->ok([
            'stats' => [
                'vehicles'      => $totals['vehicles'],
                'services'      => $totals['services'],
                'total_expense' => $totals['total_cost'],
                'reminders'     => $counts + ['open' => $counts['overdue'] + $counts['due-soon'] + $counts['upcoming']],
            ],
            'vehicles'         => $vehicles,
            'monthly_expenses' => [
                'labels' => array_map(fn($m) => $m->format('M Y'), $months),
                'values' => array_map(fn($m) => $series[$m->format('Y-m')] ?? 0.0, $months),
            ],
            'recent_services'    => array_map([$this, 'serviceRow'], (new ServiceRecord())->listForUser($uid, null, 5)),
            'upcoming_reminders' => array_map([$this, 'reminderRow'], array_slice($open, 0, 5)),
        ]);
    }

    // ---------------------------------------------------------------- GET /vehicles , /vehicles/{id}
    public function vehicles(): void
    {
        $uid = $this->auth();
        $this->ok(['vehicles' => array_map([$this, 'vehicleRow'], (new Vehicle())->allForUser($uid))]);
    }

    public function vehicle(int $id): void
    {
        $uid = $this->auth();
        $vehicles = new Vehicle();
        $v = $vehicles->findForUser($id, $uid);
        if (!$v) {
            self::fail('Vehicle not found.', 404);
        }
        $stats = $vehicles->stats($id);
        $this->ok(['vehicle' => $this->vehicleRow($v + ['service_count' => $stats['service_count'], 'total_cost' => $stats['total_cost']])]);
    }

    // ---------------------------------------------------------------- GET /services?vehicle=ID
    public function services(): void
    {
        $uid = $this->auth();
        $carId = (int) ($_GET['vehicle'] ?? 0) ?: null;
        $rows = array_map([$this, 'serviceRow'], (new ServiceRecord())->listForUser($uid, $carId));
        $this->ok(['services' => $rows, 'count' => count($rows), 'total_cost' => array_sum(array_column($rows, 'cost'))]);
    }

    // ---------------------------------------------------------------- GET /reminders?status=&vehicle=
    public function reminders(): void
    {
        $uid = $this->auth();
        $status = (string) ($_GET['status'] ?? '');
        if ($status !== '' && !in_array($status, Reminder::STATUSES, true)) {
            self::fail('Unknown status. Use one of: ' . implode(', ', Reminder::STATUSES) . '.', 400);
        }
        $carId = (int) ($_GET['vehicle'] ?? 0) ?: null;
        $this->ok(['reminders' => array_map([$this, 'reminderRow'], (new Reminder())->listForUser($uid, $carId, $status ?: null))]);
    }

    // ---------------------------------------------------------------- GET /expenses?year=YYYY
    public function expenses(): void
    {
        $uid  = $this->auth();
        $report = new Report();
        $year = (int) ($_GET['year'] ?? date('Y'));
        if ($year < 2000 || $year > 2100) {
            $year = (int) date('Y');
        }
        $from = "$year-01-01";
        $to   = "$year-12-31";

        $series = $report->monthly($uid, $from, $to);
        $labels = $values = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = date('M', mktime(0, 0, 0, $m, 1, $year));
            $values[] = $series[sprintf('%04d-%02d', $year, $m)] ?? 0.0;
        }

        $years = array_values(array_unique(array_merge($report->years($uid), [(int) date('Y'), $year])));
        rsort($years);

        $this->ok([
            'year'       => $year,
            'years'      => $years,
            'total_all'  => $report->totals($uid)['total_cost'],
            'total_year' => array_sum($values),
            'monthly'    => ['labels' => $labels, 'values' => $values],
            'by_vehicle' => array_map(fn($r) => [
                'id' => (int) $r['id'], 'name' => $r['brand'] . ' ' . $r['model'], 'registration_number' => $r['registration_number'],
                'service_count' => (int) $r['service_count'], 'total_cost' => (float) $r['total_cost'],
            ], $report->byVehicle($uid, $from, $to)),
            'by_type'    => array_map(fn($r) => [
                'name' => $r['name'], 'service_count' => (int) $r['service_count'], 'total_cost' => (float) $r['total_cost'],
            ], $report->byType($uid, $from, $to)),
        ]);
    }

    // ---------------------------------------------------------------- row formatting
    private function vehicleRow(array $v): array
    {
        return [
            'id' => (int) $v['id'], 'name' => $v['brand'] . ' ' . $v['model'], 'brand' => $v['brand'], 'model' => $v['model'],
            'image' => vehicle_image($v['vehicle_type'], (int) $v['id']),
            'manufacturing_year' => (int) $v['manufacturing_year'], 'registration_number' => $v['registration_number'],
            'vehicle_type' => $v['vehicle_type'], 'current_mileage' => (int) $v['current_mileage'],
            'service_count' => (int) ($v['service_count'] ?? 0), 'total_cost' => (float) ($v['total_cost'] ?? 0),
        ];
    }

    private function serviceRow(array $s): array
    {
        return [
            'id' => (int) $s['id'], 'vehicle_id' => (int) $s['car_id'], 'vehicle' => $s['brand'] . ' ' . $s['model'],
            'registration_number' => $s['registration_number'], 'service_type' => $s['type_name'],
            'service_date' => $s['service_date'], 'cost' => (float) $s['cost'],
            'mileage' => $s['mileage'] === null ? null : (int) $s['mileage'],
            'description' => $s['description'], 'notes' => $s['notes'],
        ];
    }

    private function reminderRow(array $r): array
    {
        [$key, $label] = reminder_status($r['due_date'], (bool) $r['is_completed']);
        return [
            'id' => (int) $r['id'], 'vehicle_id' => (int) $r['car_id'], 'vehicle' => $r['brand'] . ' ' . $r['model'],
            'registration_number' => $r['registration_number'], 'category' => $r['type_name'],
            'due_date' => $r['due_date'], 'status' => $key, 'status_label' => $label,
            'days_left' => days_until($r['due_date']), 'notes' => $r['notes'], 'completed' => (bool) $r['is_completed'],
        ];
    }
}
