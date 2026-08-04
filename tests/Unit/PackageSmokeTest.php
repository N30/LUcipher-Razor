<?php

namespace All1\LuRazor\Tests\Unit;

use All1\LuRazor\Tests\TestCase;

class PackageSmokeTest extends TestCase
{
    public function test_provider_facade_and_components_are_loadable(): void
    {
        $this->assertTrue(class_exists(\All1\LuRazor\Providers\LuRazorServiceProvider::class));
        $this->assertTrue(class_exists(\All1\LuRazor\Facades\LuRazorFacade::class));
        $this->assertTrue(class_exists(\All1\LuRazor\View\Components\Toast::class));
        $this->assertTrue(class_exists(\All1\LuRazor\View\Components\Navlist::class));
        $this->assertTrue(class_exists(\All1\LuRazor\View\Components\DynamicLayout::class));
    }

    public function test_expected_blade_views_ship_with_the_package(): void
    {
        $views = __DIR__.'/../../resources/views';

        foreach ([
            'components/dynamic-layout.blade.php',
            'components/toast.blade.php',
            'flux/navlist.blade.php',
            'index.blade.php',
            'create.blade.php',
            'edit.blade.php',
            'show.blade.php',
        ] as $view) {
            $this->assertFileExists($views.'/'.$view);
        }
    }

    public function test_config_file_ships_and_returns_array(): void
    {
        $config = require __DIR__.'/../../config/lu/razor.php';

        $this->assertIsArray($config);
    }
}
