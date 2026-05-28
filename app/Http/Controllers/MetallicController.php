<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MetallicController extends GeneralController
{
    public function metallic($id){
        foreach($this->draghiMetallici as $drago){
            if($id ==$drago["id"]){
                
                return view("detail",["drago" => $drago]);
            }
        }
      
    }
}
