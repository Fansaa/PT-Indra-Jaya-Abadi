<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
Route::get('/contact', fn() => redirect('/#contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
