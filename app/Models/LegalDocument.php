<?php

namespace App\Models;

use App\Enums\LegalDocumentEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

/**
 * @property LegalDocumentEnum $name
 * @property Carbon $deleted_at
 */
class LegalDocument extends Model
{
    use SoftDeletes, HasTranslations;

    public $translatable = ['content'];
    protected $fillable = [
        'name',
        'content',
        'started_at',
    ];

    protected function casts(): array
    {
        return [
            'name' => LegalDocumentEnum::class,
            'started_at' => 'datetime',
        ];
    }
}
