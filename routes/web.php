<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Http;
// use GuzzleHttp\Cookie\CookieJar;
use App\Http\Controllers\YandexReviewsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/reviews/fetch', [YandexReviewsController::class, 'fetch'])->name('reviews.fetch');
    Route::get('/reviews', fn () => Inertia::render('Reviews/List'))->name('reviews.list');
    Route::get('/reviews/settings', fn () => Inertia::render('Reviews/Settings'))->name('reviews.settings');
});

require __DIR__.'/auth.php';
