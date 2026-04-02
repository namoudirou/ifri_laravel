<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post("/login",[AuthController::class,"login"])->name("login");
Route::post("/register",[AuthController::class,"register"]);
Route::post("/logout",[AuthController::class,"logout"]);

Route::middleware("auth:sanctum")->group(function(){
 Route::resource('user',UserController::class)->except(["create","edit"]);
});


