<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admincontroller;
use App\Http\Middleware\Mymiddleware;

Route::get('/', function () {
    return view('index');
});



Route::post('/submit', [UserController::class, 'formdata'])->name('form.submit');



Route::middleware([Mymiddleware::class])->group(function(){

Route::get('/admin', [Admincontroller::class, 'getcontact']);



});
