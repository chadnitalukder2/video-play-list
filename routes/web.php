<?php

use App\Http\Controllers\FolderController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('folders.index'));

Route::resource('folders', FolderController::class);
Route::resource('videos', VideoController::class)->except(['index'])->names('videos');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
