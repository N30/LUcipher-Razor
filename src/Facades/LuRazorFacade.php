<?php

namespace All1\LuRazor\Facades;


use Illuminate\Support\Facades\Facade;

class LuRazorFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'LuRazor'; // This string matches what you'll bind in the Service Provider.
    }
}
