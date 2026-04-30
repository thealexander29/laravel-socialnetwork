<?php

use Illuminate\Support\Facades\Route;

Auth::routes([
    'confirm'      => false,
    'forgot'       => false,
    'login'        => true,
    'register'     => true,
    'reset'        => false,
    'verification' => false,
]);

Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
