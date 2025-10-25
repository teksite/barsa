<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Episodes;

use Illuminate\Http\Request;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\Episode;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;

class EpisodesController extends Controller
{
    public function show(Course $course, Episode $episode)
    {
        $seo = (new SeoGeneratorLogic())->generate($episode)->result;
        return view('pages.academy.episodes.show', compact('course', 'episode' ,'seo'));
    }
}
