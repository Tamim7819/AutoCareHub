<?php
/** Vehicles live in the `cars` table. Every query is limited to one user (user_id). */
class Vehicle extends Model
{
    public const TYPES = ['Sedan', 'Hatchback', 'SUV', 'Microbus', 'Pickup', 'Motorcycle', 'Other'];

    /** All vehicles of a user, with number of services and total spent. */
    public function allForUser(int $userId): array
    {
        $sql = 'SELECT c.*, COUNT(s.id) AS service_count, COALESCE(SUM(s.cost), 0) AS total_cost
                FROM cars c
                LEFT JOIN service_records s ON s.car_id = c.id
                WHERE c.user_id = ?
                GROUP BY c.id
                ORDER BY c.brand, c.model';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Short list for dropdowns. */
    public function options(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT id, brand, model, registration_number FROM cars WHERE user_id = ? ORDER BY brand, model');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Set the vehicle's mileage only if the new value is higher (mileage never goes down). */
    public function raiseMileage(int $id, int $userId, int $mileage): void
    {
        $stmt = $this->db->prepare('UPDATE cars SET current_mileage = ? WHERE id = ? AND user_id = ? AND current_mileage < ?');
        $stmt->execute([$mileage, $id, $userId, $mileage]);
    }

    /** One vehicle, only if it belongs to this user. Otherwise null. */
    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM cars WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function stats(int $id): array
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS service_count, COALESCE(SUM(cost), 0) AS total_cost FROM service_records WHERE car_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function registrationExists(int $userId, string $registration, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM cars WHERE user_id = ? AND registration_number = ? AND id <> ? LIMIT 1');
        $stmt->execute([$userId, $registration, $exceptId]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(int $userId, array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO cars (user_id, brand, model, manufacturing_year, registration_number, vehicle_type, current_mileage)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $d['brand'], $d['model'], $d['manufacturing_year'], $d['registration_number'], $d['vehicle_type'], $d['current_mileage']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE cars SET brand = ?, model = ?, manufacturing_year = ?, registration_number = ?, vehicle_type = ?, current_mileage = ?
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$d['brand'], $d['model'], $d['manufacturing_year'], $d['registration_number'], $d['vehicle_type'], $d['current_mileage'], $id, $userId]);
    }

    /** Service records and reminders of this vehicle are deleted too (ON DELETE CASCADE). */
    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM cars WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
