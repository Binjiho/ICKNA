<?php

use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 메일용 api
Route::controller(\App\Http\Controllers\AgentMail\AgentMailController::class)->prefix('mail')->group(function () {
    Route::get('template/{file}', 'template');
    Route::post('data', 'data');
});


/*
|--------------------------------------------------------------------------
| KG-Mobiliance
|--------------------------------------------------------------------------
*/
Route::controller(\App\Http\Controllers\Mobil\MobilController::class)->prefix('mobil')->group(function() {
    Route::post('init', 'MobilInit')->name('mobil.init');
    Route::match(['get', 'post'], '/paySuccess', 'paySuccess');
    Route::match(['get', 'post'], '/payFail', 'payFail');
});