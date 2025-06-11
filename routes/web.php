<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\debug_log;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard',function()
{
    return view('dashboard');
});
Route::get('/logger',[debug_log::class,'index']);

