<?php

namespace Novay\Icaptcha\Facades;

use Illuminate\Support\Facades\Facade;

class Icaptcha extends Facade
{
    /**
     * Dapatkan nama binding yang terdaftar di Service Container.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'icaptcha';
    }
}