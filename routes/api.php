<?php

use App\Http\Controllers\api\{StatistikController, AuthController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// TOKEN BEARER TEST LOCAL
// XcTMrkHleqLxmzLsqHuFHuGu4ejFMF66QupGLCAq


// TOKEN BEARER ONLINE
// AZMqURBsIlE4WbGNqX4HgO4ovXXguZMjW8IuXp85

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

});

// Route::middleware(['TokenIsVaid'])->group(function () {
// });
// INTEGRASI KE SATU DATA PROVINSI
Route::get('get/statistik-sektoral', [StatistikController::class, 'satuDataBanua']);

// INTEGRASI KE SATU DATA PUSAT
Route::get('data.json', [StatistikController::class, 'satuDataPusat']);


Route::apiResource('statistik', StatistikController::class);