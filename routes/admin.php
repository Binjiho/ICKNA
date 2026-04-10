<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// main
Route::controller(\App\Http\Controllers\Admin\Main\MainController::class)->group(function () {
    Route::get('/', 'main')->name('main');
    Route::post('data', 'data')->name('main.data');
});

// member
Route::controller(\App\Http\Controllers\Admin\Member\MemberController::class)->prefix('member')->group(function() {
    Route::get('/', 'index')->name('member');
    Route::get('domestic', 'index')->name('member.domestic');
    Route::get('overseas', 'index')->name('member.overseas');
    Route::get('withdrawal', 'index')->name('member.withdrawal');
    Route::get('modify/{sid}', 'modify')->name('member.modify');
    Route::get('{case}/exception-date', 'exceptionDate')->where('case', 'multi|one')->name('member.exception-date');

    Route::get('excel', 'excel')->name('member.excel');
    Route::post('data', 'data')->name('member.data');
});

// registration
Route::controller(\App\Http\Controllers\Admin\Registration\RegistrationController::class)->prefix('registration')->group(function() {
    Route::get('/', 'index')->name('registration');
    Route::get('withdrawal', 'index')->name('registration.withdrawal');

    Route::get('upsert/{sid}', 'upsert')->name('registration.upsert');
    Route::get('preview/{sid}', 'preview')->name('registration.preview');

    Route::get('receipt/{sid}', 'receipt')->name('registration.receipt');
    Route::get('refund/{sid}', 'refund')->name('registration.refund');
    Route::get('remail/{sid}', 'remail')->name('registration.remail');

    Route::get('excel', 'excel')->name('registration.excel');
    Route::get('custom-excel', 'customExcel')->name('registration.custom-excel');
    Route::post('data', 'data')->name('registration.data');
});

// abstract
Route::controller(\App\Http\Controllers\Admin\Abstracts\AbstractsController::class)->prefix('abstract')->group(function() {
    Route::get('/', 'index')->name("abstracts");
    Route::get('upsert/{sid}', 'upsert')->name("abstracts.upsert");
    Route::get('preview/{sid}', 'preview')->name('abstracts.preview');
    Route::get('remail/{sid}', 'remail')->name("abstracts.remail");
    Route::get('excel/backup/{case?}', 'excel')->name("abstracts.excel");
    Route::get('word/backup/{case?}', 'word')->name("abstracts.word");
    Route::get('popup/wordPreview', 'wordPreview')->name("abstracts.wordPreview");
    Route::post('data', 'data')->name('abstracts.data');
});


// 접속통계
Route::controller(\App\Http\Controllers\Admin\Stat\StatController::class)->prefix('stat')->group(function () {
    Route::get('/', 'index')->name("stat");
    Route::get('referer', 'referer')->name("stat.referer");
    Route::get('data', 'data')->name("stat.data");
});

// auth
Route::controller(\App\Http\Controllers\Admin\Auth\LoginController::class)->prefix('auth')->group(function () {
    Route::post('logout', 'logout')->name('logout');
});

require __DIR__ . '/common.php';
