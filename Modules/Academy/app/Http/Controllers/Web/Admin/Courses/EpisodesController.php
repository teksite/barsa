<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\CoursesServices;
use Modules\Academy\Http\Controllers\Services\EpisodesServices;
use Modules\Academy\Http\Requests\Admin\NewEpisodeByCourseRequest;
use Modules\Academy\Http\Requests\Admin\UpdateEpisodeByCourseRequest;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;
use Modules\Main\Services\Facade\WebResponse;

class EpisodesController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:course-edit'),
        ];
    }

    public function index(Course $course)
    {
        $results = $this->services->getAllEpisodesByCourse($course);
        $episodes = $results->data;

        $res = $this->services->trashesCount();
        $trashCount = $res->data;

        return view('academy::pages.admin..courses.episodes.index', compact('course', 'episodes', 'trashCount'));
    }


    public function create(Course $course)
    {
        return view('academy::pages.admin.courses.episodes.create', compact('course'));
    }


    public function store(NewEpisodeByCourseRequest $request , Course $course): RedirectResponse
    {
        $result = $this->services->registerEpisode($request->validated() , $course);
        return WebResponse::redirect()->byResult($result, 'admin.courses.episodes.edit')->routeParams([$course ,$result->data])->go();
    }


    public function show(Course $course , Episode $episode)
    {
        return redirect($episode->path());
    }

    public function edit(Course $course , Episode $episode)
    {
        return view('academy::pages.admin..courses.episodes.edit', compact('course', 'episode'));
    }


    public function update(UpdateEpisodeByCourseRequest $request, Course $course , Episode $episode): RedirectResponse
    {
        $result = $this->services->changeEpisode($request->validated(),$episode , $course);
        return WebResponse::redirect()->byResult($result, 'admin.courses.episodes.edit')->routeParams([$course , $episode])->go();
    }


    public function destroy(Course $course , Episode $episode)
    {
        $result = $this->services->destroyEpisode($episode);
        return WebResponse::redirect()->byResult($result, 'admin.courses.episodes.index')->routeParams($course)->go();
    }
}
