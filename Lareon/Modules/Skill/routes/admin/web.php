<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Skill\App\Http\Controllers\Web\Admin\Skills\SkillsController;

Route::resource('skills', SkillsController::class);
