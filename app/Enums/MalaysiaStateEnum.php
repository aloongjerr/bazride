<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum MalaysiaStateEnum: string implements HasLabel
{
    case JOHOR = 'JHR';
    case KEDAH = 'KDH';
    case KELANTAN = 'KTN';
    case MELAKA = 'MLK';
    case NEGERI_SEMBILAN = 'NSN';
    case PAHANG = 'PHG';
    case PERAK = 'PRK';
    case PERLIS = 'PLS';
    case PULAU_PINANG = 'PNG';
    case SABAH = 'SBH';
    case SARAWAK = 'SRW';
    case SELANGOR = 'SGR';
    case TERENGGANU = 'TRG';
    case WP_KUALA_LUMPUR = 'KUL';
    case WP_LABUAN = 'LBN';
    case WP_PUTRAJAYA = 'PJY';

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
            self::WP_LABUAN => 'WP.L.P. Labuan',
            self::WP_PUTRAJAYA => 'WP.P. Putrajaya',
        };
    }
}
