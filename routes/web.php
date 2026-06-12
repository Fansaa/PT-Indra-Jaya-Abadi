<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch')->middleware('throttle:30,1');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');
Route::get('/contact', fn() => redirect('/#contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
