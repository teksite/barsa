<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Episodes\EpisodesSyncController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Courses\CoursesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Episodes\EpisodesController;

Route::post('/courses/episodes/check-episode', [EpisodesSyncController::class, 'check'])->name('courses.episodes.check-time');
