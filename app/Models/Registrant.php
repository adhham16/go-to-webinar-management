<?php

declare(strict_types=1);

namespace App\Models;
class Registrant
{
    public ?int $id = null;
    public int $webinar_id;
    public string $first_name;
    public string $last_name;
    public string $email;

    public ?string $registrant_key = null;
    public ?string $join_url = null;

    public ?string $created_at = null;

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = $data['id'] ?? null;
            $this->webinar_id = (int)($data['webinar_id'] ?? 0);
            $this->first_name = $data['first_name'] ?? '';
            $this->last_name = $data['last_name'] ?? '';
            $this->email = $data['email'] ?? '';
            $this->registrant_key = $data['registrant_key'] ?? null;
            $this->join_url = $data['join_url'] ?? null;
            $this->created_at = $data['created_at'] ?? null;
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'webinar_id' => $this->webinar_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'registrant_key' => $this->registrant_key,
            'join_url' => $this->join_url,
            'created_at' => $this->created_at,
        ];
    }
}
