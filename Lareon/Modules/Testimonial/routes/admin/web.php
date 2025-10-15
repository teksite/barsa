<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Testimonial\App\Http\Controllers\Web\Admin\Testimonials\TestimonialsController;

Route::resource('testimonials', TestimonialsController::class);
