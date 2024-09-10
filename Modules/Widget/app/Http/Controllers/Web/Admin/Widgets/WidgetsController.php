<?php

namespace Modules\Widget\Http\Controllers\Web\Admin\Widgets;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Widget\Http\Controllers\Services\WidgetsServices;
use Modules\Widget\Http\Requests\Admin\NewWidgetRequest;
use Modules\Widget\Http\Requests\Admin\UpdateWidgetRequest;
use Modules\Widget\Models\Widget;

class WidgetsController extends Controller
{
    public function __construct(public WidgetsServices $widgetsServices)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:widget-read'),
            new Middleware('can:widget-create', only: ['create', 'store']),
            new Middleware('can:widget-edit', only: ['edit', 'update']),
            new Middleware('can:widget-delete', only: ['destroy']),
        ];
    }
    public function index()
    {
        $res = $this->widgetsServices->getAllWidgets();
        $trash = $this->widgetsServices->trashesCount();
        $widgets = $res->data;
        $trashCount = $trash->data;
        return view('widget::pages.admin.widgets.index', compact('widgets', 'trashCount'));
    }

    public function create()
    {
        return view('widget::pages.admin.widgets.create');
    }

    public function store(NewWidgetRequest $request): RedirectResponse
    {
        $result = $this->widgetsServices->registerWidget($request->validated());
        return WebResponse::byResult($result, 'admin.widgets.edit')->routeParams($result->data)->go();
    }

    public function show(Widget $widget)
    {
        abort (404);
    }


    public function edit(Widget $widget)
    {
        return view('widget::pages.admin.widgets.edit',compact('widget'));
    }


    public function update(UpdateWidgetRequest $request, Widget $widget): RedirectResponse
    {
        $result = $this->widgetsServices->changeWidget($request->validated(), $widget);
        return WebResponse::redirect()->byResult($result, 'admin.widgets.edit')->routeParams($widget)->go();
    }

    public function destroy(Widget $widget)
    {
        $result = $this->widgetsServices->destroyWidget($widget);
        return WebResponse::redirect()->byResult($result, 'admin.widgets.index')->go();
    }
}
