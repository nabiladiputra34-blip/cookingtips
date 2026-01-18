<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CookingTipController;

Route::get('/', fn() => redirect('/tips'));

Route::get('/tips', [CookingTipController::class, 'index']);
Route::get('/tips/create', [CookingTipController::class, 'create']);
Route::post('/tips', [CookingTipController::class, 'store']);

Route::view('/program', 'program');
Route::view('/kids', 'kids');
Route::view('/book', 'book');
Route::view('/gallery', 'gallery');

