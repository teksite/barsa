<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Downloads\DownloadFileController;
use Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Pages\SearchController;
use Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Pages\StaticPagesController;


Route::get('/', [StaticPagesController::class ,'home'])->name('home');
Route::get('/search', [SearchController::class ,'search'])->name('search');
//Route::get('/profiles/{user:slug}' , [UsersController::class,'show'])->name('users.show');
Route::get('downloads',[DownloadFileController::class,'download'])->name('downloads.get');


