<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Users;

Route::get('/user', [Users::class, 'index']);
Route::get('/user/{id}', [Users::class, 'show']);
Route::post('/user', [Users::class, 'store']);
Route::put('/user/{id} ', [Users::class, 'update']);
Route::delete('/user/{id}', [Users::class, 'destroy']);
