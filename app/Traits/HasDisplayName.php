<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property string $display_name
 * @method append(array|string $attributes)
 */
trait HasDisplayName
{
    public function initializeHasDisplayName(): void
    {
        $this->append('display_name');
    }
    protected string $display_name_attribute = 'name';
    protected function displayName(): Attribute
    {
        return new Attribute(
            get: fn() => str($this->{$this->display_name_attribute})->lower()->ucwords()->value()
        );
    }
}
