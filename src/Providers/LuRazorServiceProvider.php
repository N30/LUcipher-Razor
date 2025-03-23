<?php

namespace All1\LuRazor\Providers;

use Illuminate\Support\ServiceProvider;
use All1\LuRazor\Services\LuRazor;
 use Illuminate\Support\Facades\Blade;
use \All1\LuUnite\Providers\LuUniteServiceProvider;

class LuRazorServiceProvider extends LuUniteServiceProvider
{
	public function register(): void
	{
        $this->lu_addon_provider_register($this, 'razor', [
            'has_service'=>true,
            'has_facade'=>true,
        ]);
         
	}

	public function boot(): void
	{
         
        $this->lu_addon_provider_boot($this, 'razor', [
            'register_views' => true,
            'register_blade_components' => true,
        ]);
           
 

	}
 
}
