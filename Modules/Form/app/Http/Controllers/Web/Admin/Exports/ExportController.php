<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Exports;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\ExportServices;
use Modules\Form\Http\Requests\Admin\ExportReceivesRequest;
use Modules\Form\Models\Form;

class ExportController extends Controller implements HasMiddleware
{
    public function __construct(public ExportServices $services)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:form-receive-export'),
        ];
    }


    public function index()
    {
        $forms=Form::all();
        return view('form::pages.admin.export.index', compact('forms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function export(ExportReceivesRequest $request)
    {
        $services = $this->services->export($request->validated());
        return $services->data;
    }
}
