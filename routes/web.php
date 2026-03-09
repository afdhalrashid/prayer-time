<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrayerTimeController;

// Prayer Times API Routes
Route::prefix('api')->group(function () {
    Route::post('/prayer-times', [PrayerTimeController::class, 'getPrayerTimes']);
    Route::post('/location', [PrayerTimeController::class, 'getLocationName']);
    Route::get('/quotes', [PrayerTimeController::class, 'getQuotes']);
    Route::get('/announcements', [PrayerTimeController::class, 'getAnnouncements']);
});

// Vue.js SPA route - all other routes handled by Vue Router
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
