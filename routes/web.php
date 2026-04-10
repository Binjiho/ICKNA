<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/generate-sitemap', function () {
    Artisan::call('sitemap:generate');

    return "사이트맵 생성이 완료되었습니다! (public/sitemap.xml 확인)";
});

// main
Route::controller(\App\Http\Controllers\Main\MainController::class)->group(function () {
    Route::get('/', 'main')->name('main');
    Route::post('data', 'data')->name('main.data');
});

//about M1
Route::controller(\App\Http\Controllers\About\AboutController::class)->prefix('about')->group(function () {
    Route::get('welcome', 'welcome')->name('about.welcome');
    Route::get('committee', 'committee')->name('about.committee');
    Route::get('floor', 'floor')->name('about.floor');
    Route::get('overview', 'overview')->name('about.overview');
    Route::get('contact', 'contact')->name('about.contact');
    Route::get('notice', 'notice')->name('about.notice');
});

//Program M2
Route::controller(\App\Http\Controllers\Program\ProgramController::class)->prefix('program')->group(function () {
    Route::get('glance', 'glance')->name('program.glance');
    Route::get('scientific', 'scientific')->name('program.scientific');
    Route::get('speaker', 'speaker')->name('program.speaker');
    Route::get('social', 'social')->name('program.social');
});

//Abstract
Route::controller(\App\Http\Controllers\Abstracts\AbstractsController::class)->prefix('abstract')->group(function () {
    Route::get('guideline', 'guideline')->name('abstract.guideline');
    Route::get('submission', 'submission')->name('abstract.submission');
    Route::get('presentation', 'presentation')->name('abstract.presentation');
    Route::get('awards', 'awards')->name('abstract.awards');

    Route::get('regist/{sid?}', 'regist')->name('abstracts.regist');
    Route::get('preview/{sid}', 'preview')->name('abstracts.preview');
    Route::get('preview_pop/{sid}', 'preview_pop')->name('abstracts.preview_pop');
    Route::get('modify/{sid}', 'modify')->name('abstracts.modify');

    Route::post('data', 'data')->name('abstracts.data');
});

//Registration
Route::controller(\App\Http\Controllers\Registration\RegistrationController::class)->prefix('registration')->group(function () {
    Route::get('guideline', 'guideline')->name('registration.guideline');
    Route::get('online', 'online')->name('registration.online');
    Route::get('korean', 'korean')->name('registration.korean');

    Route::get('{price_unit}/apply/{sid?}', 'apply')->name('registration.apply');
    Route::get('{price_unit}/preview/{sid}', 'preview')->name('registration.preview');

    Route::post('data', 'data')->name('registration.data');
});


Route::controller(\App\Http\Controllers\Speaker\SpeakerController::class)->prefix('speaker')->group(function () {
    Route::get('speaker', 'speaker')->name('speaker.speaker');
});


//sponsorship M6
Route::controller(\App\Http\Controllers\Sponsor\SponsorController::class)->prefix('sponsor')->group(function () {
    Route::get('opp', 'opp')->name('sponsor.opp');
    Route::get('our', 'our')->name('sponsor.our');
});


//information M7
Route::controller(\App\Http\Controllers\Information\InformationController::class)->prefix('info')->group(function () {
    Route::get('venue', 'venue')->name('info.venue');
    Route::get('accom', 'accom')->name('info.accom');
    Route::get('seoul', 'seoul')->name('info.seoul');
    Route::get('useful', 'useful')->name('info.useful');
    Route::get('visa', 'visa')->name('info.visa');
});

// mypage
Route::controller(\App\Http\Controllers\Mypage\MypageController::class)->middleware('auth.check')->prefix('mypage')->group(function () {
    Route::get('/', 'index')->name('mypage');
    // Route::get('personal', 'personal')->name('mypage.personal');
    Route::get('modify', 'modify')->name('mypage.modify');
    Route::get('registration', 'registration')->name('mypage.registration');
    Route::get('receipt/{sid}', 'receipt')->name('mypage.receipt');
    Route::get('refund/{sid}', 'refund')->name('mypage.refund');
    Route::get('abstract', 'abstract')->name('mypage.abstract');

    Route::post('data', 'data')->name('mypage.data');
});

// auth
Route::prefix('auth')->group(function () {
    Route::controller(\App\Http\Controllers\Auth\AuthController::class)->group(function () {
        Route::middleware('guest')->group(function () {
            Route::get('intro', 'intro')->name('auth.intro');
            Route::match(['get', 'post'], '{kind}/signup/{sid?}', 'signup')->where('step','step1|step2|step3')->name('auth.signup');
            Route::get('forget-id', 'forgetId')->name('auth.forget-id');
            Route::get('forget-password', 'forgetPassword')->name('auth.forget-password');
        });

        Route::post('data', 'data')->name('auth.data');
    });

    Route::controller(\App\Http\Controllers\Auth\LoginController::class)->group(function () {
        Route::match(['get', 'post'], 'login', 'login')->middleware('guest')->name('login');
        Route::post('logout', 'logout')->middleware('auth.check')->name('logout');
    });
});

require __DIR__ . '/common.php';
