<?php
/** Maintenance reminders belong to a vehicle; ownership is always checked through cars.user_id. */
class Reminder extends Model
{
    public const STATUSES = ['overdue', 'due-soon', 'upcoming', 'completed'];

    /** SQL condition + parameters for one status. Mirrors reminder_status() in helpers.php. */
    private function statusCondition(string $status): array
    {
        $today = date('Y-m-d');
        $soon  = date('Y-m-d', strtotime('+' . reminder_soon_days() . ' days'));
        return match ($status) {
            'completed' => ['r.is_completed = 1', []],
            'overdue'   => ['r.is_completed = 0 AND r.due_date < ?', [$today]],
            'due-soon'  => ['r.is_completed = 0 AND r.due_date >= ? AND r.due_date <= ?', [$today, $soon]],
            'upcoming'  => ['r.is_completed = 0 AND r.due_date > ?', [$soon]],
        };
    }

    /** Reminders of a user. Optional filters: vehicle, status, open only (not completed), limit. */
    public function listForUser(int $userId, ?int $carId = null, ?string $status = null, bool $openOnly = false, ?int $limit = null): array
    {
        $sql = 'SELECT r.*, t.name AS type_name, c.brand, c.model, c.registration_number
                FROM maintenance_reminders r
                JOIN cars c          ON c.id = r.car_id
                JOIN service_types t ON t.id = r.service_type_id
                WHERE c.user_id = ?';
        $params = [$userId];
        if ($carId !== null) {
            $sql .= ' AND r.car_id = ?';
            $params[] = $carId;
        }
        if ($status !== null && in_array($status, self::STATUSES, true)) {
            [$cond, $p] = $this->statusCondition($status);
            $sql .= " AND ($cond)";
            $params = array_merge($params, $p);
        }
        if ($openOnly) {
            $sql .= ' AND r.is_completed = 0';
        }
        $sql .= ' ORDER BY r.is_completed ASC, r.due_date ASC, r.id ASC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** How many reminders are in each status. */
    public function counts(int $userId): array
    {
        $today = date('Y-m-d');
        $soon  = date('Y-m-d', strtotime('+' . reminder_soon_days() . ' days'));
        $stmt = $this->db->prepare(
            'SELECT SUM(r.is_completed = 1)                                        AS completed,
                    SUM(r.is_completed = 0 AND r.due_date < ?)                     AS overdue,
                    SUM(r.is_completed = 0 AND r.due_date >= ? AND r.due_date <= ?) AS due_soon,
                    SUM(r.is_completed = 0 AND r.due_date > ?)                     AS upcoming
             FROM maintenance_reminders r JOIN cars c ON c.id = r.car_id
             WHERE c.user_id = ?'
        );
        $stmt->execute([$today, $today, $soon, $soon, $userId]);
        $row = $stmt->fetch();
        return [
            'overdue'   => (int) $row['overdue'],
            'due-soon'  => (int) $row['due_soon'],
            'upcoming'  => (int) $row['upcoming'],
            'completed' => (int) $row['completed'],
        ];
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.* FROM maintenance_reminders r JOIN cars c ON c.id = r.car_id WHERE r.id = ? AND c.user_id = ? LIMIT 1'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO maintenance_reminders (car_id, service_type_id, due_date, notes) VALUES (?, ?, ?, ?)');
        $stmt->execute([$d['car_id'], $d['service_type_id'], $d['due_date'], $d['notes']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE maintenance_reminders SET car_id = ?, service_type_id = ?, due_date = ?, notes = ?
             WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)'
        );
        $stmt->execute([$d['car_id'], $d['service_type_id'], $d['due_date'], $d['notes'], $id, $userId]);
    }

    public function setCompleted(int $id, int $userId, bool $completed): void
    {
        $stmt = $this->db->prepare(
            'UPDATE maintenance_reminders SET is_completed = ?, completed_at = ?
             WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)'
        );
        $stmt->execute([$completed ? 1 : 0, $completed ? date('Y-m-d H:i:s') : null, $id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM maintenance_reminders WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)');
        $stmt->execute([$id, $userId]);
    }
}
