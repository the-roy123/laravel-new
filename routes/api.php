<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\RawCOntroller;

use Laravel\Sanctum;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [UserController::class, 'Register']);
Route::post('/login', [UserController::class, 'Login']);
Route::get('/view',[UserController::class,'view'])->middleware('auth:sanctum');
Route::get('/hasmany',[StudentController::class,'index']);
Route::get('/hasmanybelongs',[AddressController::class,'view']);
Route::get('/query-test',[QueryController::class,'getPaidOrders']);
Route::post('/create-user-dailymoo',[QueryController::class,'create']);
Route::get('/get-user-dailymoo',[QueryController::class,'createOrder']);
Route::get('active-subs',[RawController::class,'createOrder']);
