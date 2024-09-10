<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\EpisodesServices;
use Modules\Academy\Http\Requests\Admin\NewEpisodeByCourseRequest;
use Modules\Academy\Http\Requests\Admin\NewEpisodeRequest;
use Modules\Academy\Http\Requests\Admin\UpdateEpisodeByCourseRequest;
use Modules\Academy\Http\Requests\Admin\UpdateEpisodeRequest;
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

    public function index()
    {
        $results = $this->services->getAllEpisodes();
        $episodes = $results->data;
        $res = $this->services->trashesCount();
        $trashCount = $res->data;

        return view('academy::pages.admin.episodes.index', compact('episodes', 'trashCount'));
    }


    public function create()
    {
       // return view('academy::pages.admin.courses.episodes.create', compact('course'));
    }


    public function store(NewEpisodeRequest $request): RedirectResponse
    {
        $result = $this->services->registerEpisode($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.episodes.edit')->routeParams($result->data)->go();
    }


    public function show(Episode $episode)
    {
        return redirect($episode->path());
    }

    public function edit(Episode $episode)
    {
        return view('academy::pages.admin.episodes.edit', compact('episode'));
    }


    public function update(UpdateEpisodeRequest $request, Episode $episode): RedirectResponse
    {
        $result = $this->services->changeEpisode($request->validated(),$episode);
        return WebResponse::redirect()->byResult($result, 'admin.episodes.edit')->routeParams($episode)->go();
    }


    public function destroy(Episode $episode)
    {
        $result = $this->services->destroyEpisode($episode);
        return WebResponse::redirect()->byResult($result, 'admin.episodes.index')->go();
    }
}
