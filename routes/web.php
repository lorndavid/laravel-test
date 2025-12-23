<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\SettingController; // កុំភ្លេចបន្ទាត់នេះ
use App\Http\Controllers\ExportController;  // កុំភ្លេចបន្ទាត់នេះ

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ផ្លូវសម្រាប់ទំព័រដើម និងកត់ត្រា
Route::get('/', [GuestController::class, 'index']);
Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');

// 2. ផ្លូវសម្រាប់ Settings (ដែលអ្នកកំពុងជាប់បញ្ហា)
Route::get('/settings', [SettingController::class, 'index']);
Route::post('/settings', [SettingController::class, 'update']);

// 3. ផ្លូវសម្រាប់ Export Excel & PDF
Route::get('/export-excel', [ExportController::class, 'exportExcel']);
Route::get('/export-pdf', [ExportController::class, 'exportPdf']);
