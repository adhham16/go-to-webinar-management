<?php
declare(strict_types=1);

namespace App\Repositories;


use App\Models\Registrant;

class RegistrantRepository
{
    private string $table = 'registrants';
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    // Get all registrants
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return array_map(fn($row) => new Registrant($row), $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    // Find registrant by ID
    public function find(int $id): ?Registrant
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? new Registrant($row) : null;
    }

    // Create a new registrant
    public function create(Registrant $registrant): int
    {
        $sql = "INSERT INTO {$this->table} 
                (webinar_id, first_name, last_name, email, registrant_key, join_url, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $registrant->webinar_id,
            $registrant->first_name,
            $registrant->last_name,
            $registrant->email,
            $registrant->registrant_key,
            $registrant->join_url,
            $registrant->created_at
        ]);

        return (int)$this->db->lastInsertId();
    }

    // Delete a registrant
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Get all registrants for a specific webinar
    public function getByWebinar(int $webinarId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE webinar_id = ?");
        $stmt->execute([$webinarId]);
        return array_map(fn($row) => new Registrant($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
