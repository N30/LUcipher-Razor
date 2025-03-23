<?php

namespace All1\LuRazor\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navlist extends Component
{
    public $list;
    public $type;
    public $model;

    public function __construct($list=[], $model='default',$type='default')
    {
        //dd($model) ;
        $this->model = $model;
        $this->list = $list;
        $this->type = $type;
    }

    public function render()
    {
        if($this->model=='lu_models') {
            dd("THIS FEATuRE MOVED TO LU_MODELS WHERE IT BELONDS");
        }else {
            $file = 'navlist';
        }
        return view('lu_razor::'.config('lu::razor.ui').'.'.$file)
            ->with('type', $this->type)
            ->with('iterable', $this->list);
    }
}