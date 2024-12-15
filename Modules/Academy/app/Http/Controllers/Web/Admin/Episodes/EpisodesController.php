<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Logics\EpisodesLogic;
use Modules\Academy\Http\Requests\Admin\EpisodeRequest;
use Modules\Academy\Models\Episode;
use Modules\Main\Services\Facade\WebResponse;

class EpisodesController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodesLogic $logic)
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
        $results = $this->logic->getAllEpisodes();
        $episodes = $results->data;
        $res = $this->logic->trashesCount();
        $trashCount = $res->data;

        return view('academy::pages.admin.episodes.index', compact('episodes', 'trashCount'));
    }


    public function edit(Episode $episode)
    {
        return view('academy::pages.admin.episodes.edit', compact('episode'));

    }

    public function update(EpisodeRequest $request ,Episode $episode)
    {
        $result = $this->logic->changeEpisode($request->validated(),$episode);
        return WebResponse::redirect()->byResult($result, 'admin.academy.episodes.edit')->params($episode)->go();

    }

    public function destroy(Episode $episode)
    {
        $result = $this->logic->destroyEpisode($episode);
        return WebResponse::redirect()->byResult($result, 'admin.academy.episodes.index')->go();
    }
}
