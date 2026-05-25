<?php

namespace Freekart\Freekart\Facades;

use Illuminate\Support\Facades\Facade;

class FreekartFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'freekart';
    }
}
