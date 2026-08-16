<?php

namespace App\Rules;

use App\Models\Route;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Translation\PotentiallyTranslatedString;
use Illuminate\Validation\Rules\Unique;

class UniqueRoute implements ValidationRule, DataAwareRule
{
    /**
     * All the data under validation.
     *
     * @var array<string, mixed>
     */
    protected array $data = [];

    /**
     * Run the validation rule.
     *
     * @param Closure(string, ?string=): PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $data = $this->data['data'];

        $exists = Route::query()
            ->where('location_id', $data['location_id'])
            ->where('destination_id', $data['destination_id'])
            ->when($data['id'] ?? null, function (Builder $query) use ($data) {
                $query->where('id', '!=', $data['id']);
            })
            ->ownedByProvider()
            ->exists();

        if ($exists) {
            $fail('validation.unique_route')->translate();
        }
    }

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }
}
