<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SettingController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('index');
Route::get('/articles', function () {
    return view('articles');
})->name('articles');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles', [VideoController::class, 'index'])->name('articles.index');
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

Route::post('/videos/{video}/views', [VideoController::class, 'increaseViews'])
    ->name('videos.views');
