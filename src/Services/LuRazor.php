<?php

namespace All1\LuRazor\Services;

use \All1\LuModels\Models\LuModel;

class LuRazor
{

    public static $ui;

    public function __construct()
    {
        //dd(config('lu::razer.ui'));
        //later config needs to be implemented laravel style
        self::$ui = config('lu::razor.ui','flux');//leter: config('Lu_Razor.ui');
    }

    public static function getUI()
    {
        return self::$ui;
    }

    public static function menu_lu_models()
    {
        return self::make_menu(  self::lu_mode_structure_helper( LuModel::getLuModels() ) );
    }

    public static function menu_non_lu_models()
    {
        return self::make_menu(  self::lu_mode_structure_helper( LuModel::getNonLuModels() ) );
    }

    public static function menu_models()
    {
        return self::make_menu(  self::lu_mode_structure_helper( LuModel::getModels() ));
    }

    

    public static function lu_mode_structure_helper($iterable){
       /* $formated = [];

        foreach($iterable as $key => $value){
            $formated[] = [
                'label'=>\Str::plural( $value['name'] ),
                'route'=>'#',//route('lu::web.resourcec', ['model'=>$key])
            ];

            $iterable[$key] = [
                'label'=>$value,
                'route'=>'#',//route('lu::web.resourcec', ['model'=>$key])
            ];

        }
        return $formated;*/
        return $iterable; //this is all to have control later if needed
    }

    public static function make_menu($iterable) {

        //return rendered view
        $html = view('lu_razor::'.self::getUI().'.menu', ['iterable' => $iterable])->render();
        return $html;
    }
}
