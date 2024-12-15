<?php

namespace Modules\Academy\Http\Controllers\Web\Client\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;

class EpisodesController extends Controller
{
    public function show(Course $course, Episode $episode)
    {
        $seo=$episode->generateSeo();
        return view('pages.academy.episodes.show', compact('course', 'episode' ,'seo'));
    }

}
