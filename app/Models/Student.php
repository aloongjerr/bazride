<?php

namespace App\Models;

use App\Enums\GenderEnum;
use App\Enums\StudentIdentityTypeEnum;
use App\Enums\StudentStatusEnum;
use App\Traits\HasPostcodeOptionLabel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property integer $guardian_id
 * @property string $name
 * @property StudentIdentityTypeEnum $identity_type
 * @property string $identity_no
 * @property GenderEnum $gender
 * @property StudentStatusEnum $status
 *
 * @property Guardian $guardian
 */
class Student extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'guardian_id',
        'name',
        'photo',
        'identity_type',
        'identity_no',
        'gender',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'identity_type' => StudentIdentityTypeEnum::class,
            'gender' => GenderEnum::class,
            'status' => StudentStatusEnum::class,
        ];
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function routeSubscriptions(): HasManyThrough
    {
        return $this->hasManyThrough(RouteSubscription::class, Passenger::class);
    }

    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media|Media|null $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->keepOriginalImageFormat();
    }
}
