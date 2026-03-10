<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class LegalDocuments extends Model
{
    use HasTranslations;

    public $translatable = ['name', 'content'];
    protected $fillable = [
        'name',
        'slug',
        'content',
        'started_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereNull('expired_at');
    }

    #[Scope]
    protected function expired(Builder $query): void
    {
        $query->whereNotNull('expired_at');
    }
}
