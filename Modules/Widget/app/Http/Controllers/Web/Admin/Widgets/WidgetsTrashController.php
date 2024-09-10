<?php

namespace Modules\Widget\Http\Controllers\Web\Admin\Widgets;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Widget\Http\Controllers\Services\WidgetsServices;
use Modules\Widget\Models\Widget;

class WidgetsTrashController extends Controller implements HasMiddleware
{
    public function __construct(public WidgetsServices $widgetsServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:widget-delete'),
        ];
    }

    public function index()
    {
        $res =$this->widgetsServices->getAllTrashes();
        $widgets=$res->data;

        return view('widget::pages.admin.widgets.trash',compact('widgets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->widgetsServices->restoreOne($id);
        return WebResponse::byResult($result, 'admin.widgets.trash.index')->go();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->widgetsServices->deleteOne($id);
        return WebResponse::byResult($result, 'admin.widgets.trash.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->widgetsServices->restoreAll();
        return WebResponse::byResult($result, 'admin.widgets.index')->go();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->widgetsServices->deleteAll();
        return WebResponse::byResult($result, 'admin.widgets.index')->go();
    }
}
