<?php

namespace App\ValueObjects;

use AllowDynamicProperties;
use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

class PendingUser implements Arrayable, JsonSerializable
{
    public string $name;
    public string $email;
    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->email = $data['email'];
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

    public function jsonSerialize(): string
    {
        return json_encode($this->toArray());
    }
}
