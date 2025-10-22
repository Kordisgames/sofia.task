<?php

use App\Http\Controllers\LeadController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

// Главная страница - редирект на создание лида
Route::get('/', function () {
    return redirect()->route('leads.create');
});

// Маршруты для работы с лидами
Route::prefix('leads')->name('leads.')->group(function () {
    Route::get('/create', [LeadController::class, 'create'])->name('create');
    Route::post('/store', [LeadController::class, 'store'])->name('store');
    Route::post('/api/store', [LeadController::class, 'storeApi'])->name('api.store');
});

// Маршруты для работы со статусами
Route::prefix('statuses')->name('statuses.')->group(function () {
    Route::get('/', [StatusController::class, 'index'])->name('index');
    Route::post('/api/get', [StatusController::class, 'getStatuses'])->name('api.get');
});
