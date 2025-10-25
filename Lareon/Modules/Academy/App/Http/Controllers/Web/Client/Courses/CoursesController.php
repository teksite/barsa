<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Courses;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Course as CourseModel;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Spatie\SchemaOrg\Course;
use Spatie\SchemaOrg\Schema;

class CoursesController extends Controller
{


    public function index()
    {
        $page=Page::where('label','course-index')->first() ?? null;
        $seo = $page ? (new SeoGeneratorLogic())->generate($page)->result : null;
        $seo .= $this->makeSeoSchema();

        $groups = Cache::remember('courses.groups', now()->addMonths(6), function () {
            return CourseGroup::query()->with('courses')->orderBy('order')->orderBy('order')->get();
        });


        return view('pages.academy.courses.index',compact('seo' ,'page' ,'groups'));
    }

    public function show(Course $course)
    {
        $seo = (new SeoGeneratorLogic())->generate($course)->result;
        return view('pages.academy.courses.show', compact('course' ,'seo'));
    }

    private function makeSeoSchema()
    {
        $courses = Cache::remember('courses.all', now()->addMonths(6), function () {
            return CourseModel::query()->select('id', 'title', 'slug', 'featured_image', 'updated_at' ,'body', 'excerpt')
                ->limit(10)
                ->get();
        });

        $appName = config('app.name');
        $provider = Schema::organization()
            ->name(__($appName))
            ->sameAs(url('/'));

        $instructor = Schema::person()
            ->name(__($appName));

        $courseSchemas = $courses->map(function ($course) use ($provider, $instructor) {
            return Schema::course()
                ->name($course->title)
                ->description($course->excerpt ?? __('this course is about :title in :site' , ['title' => $course->title ,'site'=>__(config('app.name'))]))
                ->image($course->featured_image ? url($course->featured_image) : asset('/storage/admin/image-placeholder.jpg'))
                ->url($course->path())
                ->provider($provider)
                ->author($instructor);
        });

        return Schema::itemList()
            ->itemListOrder('http://schema.org/ItemListOrderAscending')
            ->numberOfItems($courseSchemas->count())
            ->itemListElement(
                $courseSchemas->values()->map(function ($schemaItem, $index) {
                    return Schema::listItem()
                        ->position($index + 1)
                        ->item($schemaItem);
                })->toArray()
            )->toScript();
    }
}
