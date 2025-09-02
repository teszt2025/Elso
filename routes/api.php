<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teszt;
use App\Http\Controllers\TextController;
use App\Http\Controllers\NumberController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("/test", function(){

    return "Ez a test végpont";
});

Route::get("/teszt/{id?}/{name}", [Teszt::class, "teszt"]);

Route::get("/double/{number}", function($number){

    return $number * 2;
});

Route::get("/name/{name}", function($name){

    return "Hello, " . $name;
});

Route::get("/text", [TextController::class, "printText"]);
Route::get("/numberPlusFifty/{number}", [NumberController::class, "plusFifty"]);
