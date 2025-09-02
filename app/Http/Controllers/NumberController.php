<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NumberController extends Controller
{
    public function plusFifty($number){

        $data=[
            (int)$number,
            $number + 50
        ];
        return $data;
    }
}
