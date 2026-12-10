<?php
/** Read-only aggregate queries for the dashboard and expense reports. All limited to one user. */
class Report extends Model
{
    /** Vehicles, service records and total money spent. */
    public function totals(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT (SELECT COUNT(*) FROM cars WHERE user_id = ?) AS vehicles,
                    COUNT(s.id) AS services, COALESCE(SUM(s.cost), 0) AS total_cost
             FROM service_records s JOIN cars c ON c.id = s.car_id WHERE c.user_id = ?'
        );
        $stmt->execute([$userId, $userId]);
        $row = $stmt->fetch();
        return ['vehicles' => (int) $row['vehicles'], 'services' => (int) $row['services'], 'total_cost' => (float) $row['total_cost']];
    }

    /** Spending per month between two dates: ['2026-07' => 1500.5, ...]. Months without services are missing. */
    public function monthly(int $userId, string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(s.service_date, '%Y-%m') AS ym, SUM(s.cost) AS total
             FROM service_records s JOIN cars c ON c.id = s.car_id
             WHERE c.user_id = ? AND s.service_date >= ? AND s.service_date <= ?
             GROUP BY ym"
        );
        $stmt->execute([$userId, $from, $to]);
        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $out[$row['ym']] = (float) $row['total'];
        }
        return $out;
    }

    /** Spending per vehicle (every vehicle is listed, even with 0 services). */
    public function byVehicle(int $userId, string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.brand, c.model, c.registration_number,
                    COUNT(s.id) AS service_count, COALESCE(SUM(s.cost), 0) AS total_cost
             FROM cars c
             LEFT JOIN service_records s ON s.car_id = c.id AND s.service_date >= ? AND s.service_date <= ?
             WHERE c.user_id = ?
             GROUP BY c.id
             ORDER BY total_cost DESC, c.brand, c.model'
        );
        $stmt->execute([$from, $to, $userId]);
        return $stmt->fetchAll();
    }

    /** Spending per service type. */
    public function byType(int $userId, string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.name, COUNT(s.id) AS service_count, SUM(s.cost) AS total_cost
             FROM service_records s
             JOIN cars c          ON c.id = s.car_id
             JOIN service_types t ON t.id = s.service_type_id
             WHERE c.user_id = ? AND s.service_date >= ? AND s.service_date <= ?
             GROUP BY t.id ORDER BY total_cost DESC'
        );
        $stmt->execute([$userId, $from, $to]);
        return $stmt->fetchAll();
    }

    /** Years that have at least one service record, newest first. */
    public function years(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT DISTINCT YEAR(s.service_date) AS y FROM service_records s JOIN cars c ON c.id = s.car_id
             WHERE c.user_id = ? ORDER BY y DESC'
        );
        $stmt->execute([$userId]);
        return array_map('intval', array_column($stmt->fetchAll(), 'y'));
    }
}
