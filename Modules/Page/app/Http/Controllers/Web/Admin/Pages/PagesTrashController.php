<?php

namespace Modules\Page\Http\Controllers\Web\Admin\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Page\Http\Controllers\Services\PagesServices;

class PagesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public PagesServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:page-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $pages=$res->data;

        return view('page::pages.admin.pages.trash',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.pages.trash.index')->go();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.pages.trash.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.pages.index')->go();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.pages.index')->go();
    }



}
