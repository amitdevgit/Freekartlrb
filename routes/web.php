<?php

use Illuminate\Support\Facades\Route;
use Amit\Calculator\Facades\CalculatorFacade as Calculator;
use Freekart\Freekart\Facades\FreekartFacade as Freekart;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', function () {

    return Calculator::add(10,20);

});
Route::get('/p', function () {

    return Freekart::hello();

});

