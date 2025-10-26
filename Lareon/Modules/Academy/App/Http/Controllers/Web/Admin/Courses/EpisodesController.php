<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Http\Requests\Admin\NewEpisodeRequest;
use Lareon\Modules\Academy\App\Http\Requests\Admin\UpdateEpisodeRequest;
use Lareon\Modules\Academy\App\Logic\EpisodeLogic;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\Episode;
use Teksite\Lareon\Facade\WebResponse;

class EpisodesController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodeLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.course.read'),
            new Middleware('can:admin.course.create', only: ['create', 'store']),
            new Middleware('can:admin.course.edit', only: ['edit', 'update']),
            new Middleware('can:admin.course.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {

        $episodes = $this->logic->getByCourse($course)->result;
        $count = $this->logic->trashCount()->result;

        return view('academy::admin.pages.courses.episodes.index', compact('course', 'episodes', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        return view('academy::admin.pages.courses.episodes.create', compact('course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewEpisodeRequest $request, Course $course)
    {
        $res = $this->logic->registerByCourse($request->validated(), $course);
        return WebResponse::byResult($res, route('admin.academy.courses.episodes.edit', ['course'=>$course,'episode'=>$res->result]))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course, Episode $episode)
    {
        return redirect($episode->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Episode $episode)
    {
        return view('academy::admin.pages.courses.episodes.edit', compact('course', 'episode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEpisodeRequest $request, Course $course, Episode $episode)
    {
        $res = $this->logic->change($request->validated(), $episode);
        return WebResponse::byResult($res, route('admin.academy.courses.episodes.edit', [$course, $episode]))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Episode $episode)
    {
        $res = $this->logic->delete($episode);
        return WebResponse::byResult($res, route('admin.academy.courses.episodes.index', $course))->go();
    }
}
