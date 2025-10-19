<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Episodes;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Logic\EpisodeLogic;
use Teksite\Lareon\Facade\WebResponse;

class EpisodesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodeLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.course.delete'),
            new Middleware('can:admin.course.trash', only: ['prune', 'flush']),

        ];
    }

    public function index()
    {
        $episodes = $this->logic->getTrashes()->result;
        return view('academy::admin.pages.episodes.trash', compact('episodes'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.academy.episodes.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.academy.episodes.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.academy.episodes.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.academy.episodes.index'))->go();
    }

}
