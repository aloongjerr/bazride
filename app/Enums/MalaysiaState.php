<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum MalaysiaState: string implements HasLabel
{
    case JOHOR = 'johor';
    case KEDAH = 'kedah';
    case KELANTAN = 'kelantan';
    case MELAKA = 'melaka';
    case NEGERI_SEMBILAN = 'negeri_sembilan';
    case PAHANG = 'pahang';
    case PERAK = 'perak';
    case PERLIS = 'perlis';
    case PULAU_PINANG = 'pulau_pinang';
    case SABAH = 'sabah';
    case SARAWAK = 'sarawak';
    case SELANGOR = 'selangor';
    case TERENGGANU = 'terengganu';
    case WP_KUALA_LUMPUR = 'wp_kuala_lumpur';
    case WP_PUTRAJAYA = 'wp_putrajaya';
    case WP_LABUAN = 'wp_labuan';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::JOHOR => 'Johor',
            self::KEDAH => 'Kedah',
            self::KELANTAN => 'Kelantan',
            self::MELAKA => 'Melaka',
            self::NEGERI_SEMBILAN => 'Negeri Sembilan',
            self::PAHANG => 'Pahang',
            self::PERAK => 'Perak',
            self::PERLIS => 'Perlis',
            self::PULAU_PINANG => 'Pulau Pinang',
            self::SABAH => 'Sabah',
            self::SARAWAK => 'Sarawak',
            self::SELANGOR => 'Selangor',
            self::TERENGGANU => 'Terengganu',
            self::WP_KUALA_LUMPUR => 'W.P. Kuala Lumpur',
            self::WP_PUTRAJAYA => 'WP.P. Putrajaya',
            self::WP_LABUAN => 'WP.L.P. Labuan',
        };
    }
}
