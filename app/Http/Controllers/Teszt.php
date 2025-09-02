<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Teszt extends Controller{
    
    public function teszt( $id = null, $name ){

        $data = [

            $id, $name
        ];
        //return "Ez a user azonosítója: " . $id;
        return $data;
    }
}
