<?php

namespace All1\LuRazor\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Session;

class Toast extends Component
{
    
    public $title='Hello'; 
    public $type;
    public $expanded = true;
    public $show = false;
    public $position;
    public $description;    
    public $message;
    public $more_toasts = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
 
        if(Session::has('toast')){ 
            $toast = (Session::get('toast'));
            
            if(!is_array($toast)) {
                $toast =  ((array) json_decode($toast));
                $this->title = $toast['title']??'';
                $this->description = $toast['message']??'';
            // $this->message = $toast['message']??'';
                $this->type = $toast['type']??'success';
                $this->expanded = $toast['expanded']??'true';
                $this->show = 1;
                $this->position = $toast['position']??'top-right';
            }else {
                $c=0;
                foreach($toast as $v) { $c++;
                    $t =  ((array) json_decode($v));
                    if($c==1){ 
                        $this->title = $t['title']??'Error';
                        $this->description = $t['message']??'Something went wrong';
                        $this->type = $t['type']??'error';
                        $this->expanded = $t['expanded']??'true';
                        $this->show = 1;
                        $this->position = $t['position']??'top-right';
                    }else {
                        $this->more_toasts[] = $t;
                    }
                }
            }
            \Session::forget('toast');
        }else {
            $this->show = 0;
        } 
      
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
         
        return view('lu_razor::components.toast')
            ->with('title', $this->title)
            ->with('description', $this->description) 
            ->with('type', $this->type)
            ->with('expanded', $this->expanded)
            ->with('show', $this->show)
            ->with('position', $this->position)
            ->with('more_toasts', $this->more_toasts);
    }
}
