<?php

namespace App\Casts;

use App\ValueObjects\PendingUser;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class AsPendingUser implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {

        return $value ? new PendingUser(json_decode($value, true)) : null;
    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value instanceof PendingUser) {
            return $value->jsonSerialize();
        }
        if (is_array($value)) {
            return json_encode($value);
        }

        return $value;
    }
}
