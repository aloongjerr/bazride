<?php

namespace App;

class BazrideCore
{
    /**
     * @param string $subDomain
     * @return string
     */
    public function generateSubDomain(string $subDomain): string
    {
        return $subDomain . config('session.domain');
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
