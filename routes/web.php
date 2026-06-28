<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index', ['name' => 'ali']);
});
Route::get('/xxx', function () {
    return 'Hello';
})->name('hello');
Route::get('/hello', function () {
    return 'Hello';
});
Route::get('/greet/{name}', function ($name) {
    return 'Hello ' . $name . '!';
});
Route::fallback(function () {
    return 'Still got somewhere!';
});
