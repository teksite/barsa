<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\EpisodesServices;
use Modules\Main\Services\Facade\WebResponse;

class EpisodesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public EpisodesServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:course-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $episodes=$res->data;

        return view('academy::pages.admin.episodes.trash',compact('episodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.episodes.trash.index')->go();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.episodes.trash.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.episodes.index')->go();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.episodes.index')->go();
    }


}
