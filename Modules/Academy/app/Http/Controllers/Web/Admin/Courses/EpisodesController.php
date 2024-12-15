<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Logics\EpisodesLogic;
use Modules\Academy\Http\Requests\Admin\EpisodeByCourseRequest;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;
use Modules\Main\Services\Facade\WebResponse;

class EpisodesController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodesLogic $services)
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

        return view('academy::pages.admin.courses.episodes.index', compact('course', 'episodes', 'trashCount'));
    }


    public function create(Course $course)
    {
        return view('academy::pages.admin.courses.episodes.create', compact('course'));
    }


    public function store(EpisodeByCourseRequest $request , Course $course): RedirectResponse
    {
        $result = $this->services->registerEpisode($request->validated() , $course);
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.episodes.edit')->params([$course ,$result->data])->go();
    }


    public function show(Course $course , Episode $episode)
    {
        return redirect($episode->path());
    }

    public function edit(Course $course , Episode $episode)
    {
        return view('academy::pages.admin..courses.episodes.edit', compact('course', 'episode'));
    }


    public function update(EpisodeByCourseRequest $request, Course $course , Episode $episode): RedirectResponse
    {
        $result = $this->services->changeEpisode($request->validated(),$episode , $course);
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.episodes.edit')->params([$course , $episode])->go();
    }


    public function destroy(Course $course , Episode $episode)
    {
        $result = $this->services->destroyEpisode($episode);
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.episodes.index')->params($course)->go();
    }


}
