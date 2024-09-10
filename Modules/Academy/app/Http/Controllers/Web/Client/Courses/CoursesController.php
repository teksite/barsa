<?php

namespace Modules\Academy\Http\Controllers\Web\Client\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\CourseGroup;
use Modules\Main\Traits\Seo\SeoGenerator;

class CoursesController extends Controller
{
    use SeoGenerator;

    public function index()
    {
        $seo =$this->generateSeo([
            'seo_type'=>'CollectionPage',
            'title'=>__('educational courses') . ' - ' .config('app.name'),
            'description'=>'برسا نوین رای با ارائه نرم افزارهای مختلف و پشتیبانی مدادم توانسته است نظر بسیاری از شرکت ها را جذب کند',
            'breadcrumb'=>[
                config('blog.blog_title')=>request()->fullUrl()
            ],
            'listItems'=>Course::query()->latest()->take(10)->get(['id','title','slug'])->toArray(),
        ]);

        cache()->forget('allCoursesGroups');
        if(!cache()->has('allCoursesGroups')){
            cache()->put('allCoursesGroups',CourseGroup::query()->with('courses')->get(),now()->addMonths(6));
        }
        $groups=cache()->get('allCoursesGroups');

        return view('pages.academy.courses.index', compact('groups' ,'seo'));
    }

    public function show(Course $course)
    {
        $seo =$course->generateSeo();

        return view('pages.academy.courses.show', compact('course','seo'));
    }


}
