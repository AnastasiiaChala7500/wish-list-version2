<?php

//use Illuminate\Support\Facades\Route;
//
//Route::get('/', function () {
//    return view('welcome');
//});

use Telegram\Bot\Laravel\Facades\Telegram;

Route::get('/test-bot', function () {
    $response = Telegram::getMe();
    return $response;
});
