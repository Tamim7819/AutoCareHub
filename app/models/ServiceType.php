<?php
class ServiceType extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT id, name, for_reminder FROM service_types ORDER BY id')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, for_reminder FROM service_types WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Only the categories allowed for maintenance reminders. */
    public function forReminders(): array
    {
        return $this->db->query('SELECT id, name FROM service_types WHERE for_reminder = 1 ORDER BY id')->fetchAll();
    }
}
