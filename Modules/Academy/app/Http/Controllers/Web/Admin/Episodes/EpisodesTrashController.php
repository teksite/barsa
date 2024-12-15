<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Logics\EpisodesLogic;
use Modules\Main\Services\Facade\WebResponse;

class EpisodesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodesLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:course-edit'),
            new Middleware('can:course-force-delete', only: ['prune', 'flush']),
        ];
    }

    public function index()
    {
        $res = $this->logic->getAllTrashes();
        $episodes = $res->data;
        $trash = $this->logic->trashesCount();
        $trashCount = $trash->data;
        return view('academy::pages.admin.episodes.trash', compact('episodes', 'trashCount'));
    }


    public function undo($id): RedirectResponse
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, 'admin.academy.episodes.trash.index')->go();
    }

    public function prune($id): RedirectResponse
    {
        $result = $this->logic->deleteOne($id);
        return WebResponse::byResult($result, 'admin.academy.episodes.trash.index')->go();
    }

    public function restore(): RedirectResponse
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, 'admin.academy.episodes.index')->go();
    }


    public function flush(): RedirectResponse
    {
        $result = $this->logic->deleteAll();
        return WebResponse::byResult($result, 'admin.academy.episodes.index')->go();
    }

}
