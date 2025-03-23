<?php

namespace All1\LuRazor\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DynamicLayout extends Component
{
    public $layout;

    public function __construct($layout)
    {
        $this->layout = $layout;
    }

    public function render()
    {
        return view('lu_razor::components.dynamic-layout');
    }
}