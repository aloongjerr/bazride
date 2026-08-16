<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasAttributes;

/**
 * @property string $option_label
 * @method append(array|string $attributes)
 */
trait HasPostcodeOptionLabel
{
    public function initializeHasPostcodeOptionLabel(): void
    {
        $this->append('option_label');
    }

    protected function optionLabel(): Attribute
    {

        return new Attribute(
            get: fn() => "<div>{$this->name}</div><span class='text-gray-600 dark:text-gray-400'>{$this->getFormatedPostcodeLabel()}</span>"
        );
    }

    public function getFormatedPostcodeLabel(): string
    {
        return "{$this->postcode} {$this->city}, {$this->state->getLabel()}";
    }
}
