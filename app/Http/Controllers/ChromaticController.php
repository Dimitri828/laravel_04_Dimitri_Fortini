<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChromaticController extends GeneralController
{
    public function chromatic($id){
     foreach ($this->draghiCromatici as $drago) {
        if ($id == $drago["id"]) {
            return view("detail",["drago"=>$drago]);
            
        }
     }   
    }
}
