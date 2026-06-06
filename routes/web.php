<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\HomeController;

// Routes dibangun bertahap sesuai plan (Task 4, 10, 11, 12).
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Stub routes - will be replaced in Task 11
Route::get('/projects/{project}', fn() => '')->name('projects.show');
Route::get('/projects', fn() => '')->name('projects.index');
