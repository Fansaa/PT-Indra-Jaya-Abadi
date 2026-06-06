<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;

// Routes dibangun bertahap sesuai plan (Task 4, 10, 11, 12).
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
