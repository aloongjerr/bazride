<?php

namespace App;

class BazrideCore
{
    /**
     * @param string $subDomain
     * @return string
     */
    public function generateSubDomain(string $subDomain = null): string
    {
        if (empty($subDomain)) {
            return str(config('session.domain'))->trim('.')->value();
        }
        return $subDomain . config('session.domain');
    }

    public static function getCurrency(): string
    {
        return 'MYR';
    }
//    public function __construct()
//    {
//    }
//
//    public function __invoke(): void
//    {
//        //
//    }
}
