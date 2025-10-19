<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Courses;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Episode;
use Lareon\Modules\Blog\App\Models\Post;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Spatie\SchemaOrg\Course;

class CoursesController extends Controller
{
    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page=Page::where('label','course.index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;

        return view('pages.courses.index',compact('seo' ,'page'));
    }

    public function show(Course $course)
    {
        $seo = (new SeoGeneratorLogic())->generate($course)->result;
        return view('pages.academy.course.show', compact('course' ,'seo'));
    }
}
