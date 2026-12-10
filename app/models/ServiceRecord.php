<?php
/** Service records belong to a vehicle (car_id); ownership is always checked through cars.user_id. */
class ServiceRecord extends Model
{
    /** All records of a user (newest first), optionally only for one vehicle. */
    public function listForUser(int $userId, ?int $carId = null, ?int $limit = null): array
    {
        $sql = 'SELECT s.*, t.name AS type_name, c.brand, c.model, c.registration_number
                FROM service_records s
                JOIN cars c          ON c.id = s.car_id
                JOIN service_types t ON t.id = s.service_type_id
                WHERE c.user_id = ?';
        $params = [$userId];
        if ($carId !== null) {
            $sql .= ' AND s.car_id = ?';
            $params[] = $carId;
        }
        $sql .= ' ORDER BY s.service_date DESC, s.id DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** One record, only if its vehicle belongs to this user. */
    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.* FROM service_records s JOIN cars c ON c.id = s.car_id WHERE s.id = ? AND c.user_id = ? LIMIT 1'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO service_records (car_id, service_type_id, service_date, cost, mileage, description, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$d['car_id'], $d['service_type_id'], $d['service_date'], $d['cost'], $d['mileage'], $d['description'], $d['notes']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE service_records
             SET car_id = ?, service_type_id = ?, service_date = ?, cost = ?, mileage = ?, description = ?, notes = ?
             WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)'
        );
        $stmt->execute([$d['car_id'], $d['service_type_id'], $d['service_date'], $d['cost'], $d['mileage'], $d['description'], $d['notes'], $id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM service_records WHERE id = ? AND car_id IN (SELECT id FROM cars WHERE user_id = ?)');
        $stmt->execute([$id, $userId]);
    }
}
