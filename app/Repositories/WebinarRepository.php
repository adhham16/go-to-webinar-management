<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Webinar;
use PDO;

class WebinarRepository
{
    private string $table = 'webinars';
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    // Get all webinars
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return array_map(fn($row) => new Webinar($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // Find by ID
    public function find(int $id): ?Webinar
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Webinar($row) : null;
    }

    // Create new webinar
    public function create(Webinar $webinar): int
    {
        $sql = "INSERT INTO {$this->table} 
                (name, description, start_time, end_time, webinar_key, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $webinar->name,
            $webinar->description,
            $webinar->start_time,
            $webinar->end_time,
            $webinar->webinar_key,
            $webinar->created_at,
            $webinar->updated_at
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Update webinar
    public function update(Webinar $webinar): bool
    {
        $sql = "UPDATE {$this->table} SET
                name = ?, description = ?, start_time = ?, end_time = ?, webinar_key = ?, updated_at = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $webinar->name,
            $webinar->description,
            $webinar->start_time,
            $webinar->end_time,
            $webinar->webinar_key,
            $webinar->updated_at,
            $webinar->id
        ]);
        return true;
    }

    // Delete webinar
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

}
