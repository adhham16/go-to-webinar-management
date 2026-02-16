<?php

declare(strict_types=1);

namespace App\Models;
class Webinar
{
    public ?int $id = null;
    public string $name;
    public string $description;
    public string $start_time;
    public string $end_time;

    // GotoWebinar fields
    public ?string $webinar_key;

    public ?string $created_at;
    public ?string $updated_at;

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = $data['id'] ?? null;
            $this->name = $data['name'] ?? '';
            $this->description = $data['description'] ?? '';
            $this->start_time = $data['start_time'] ?? '';
            $this->end_time = $data['end_time'] ?? '';
            $this->webinar_key = $data['webinar_key'] ?? null;
            $this->created_at = $data['created_at'] ?? null;
            $this->updated_at = $data['updated_at'] ?? null;
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'webinar_key' => $this->webinar_key,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
