<?php

use App\Http\Controllers\Web\Client\StaticPages\HomeController;
use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Web\Client\Files\DownloadFilesController;
use Modules\Main\Http\Controllers\Web\Client\Search\SearchController;

Route::get('/', [HomeController::class ,'show'])->name('home');

Route::get('downloads/{fielname}',[DownloadFilesController::class,'downloads'])->name('downloads.get');

Route::get('/search', [SearchController::class, 'index'])->name('search');
