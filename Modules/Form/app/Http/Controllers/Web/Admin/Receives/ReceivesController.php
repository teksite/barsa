<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Receives;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\ReceivesServices;
use Modules\Form\Http\Requests\Admin\UpdateFormReceiveRequest;
use Modules\Form\Models\Form;
use Modules\Form\Models\FormReceive;
use Modules\Main\Services\Facade\WebResponse;

class ReceivesController extends Controller implements HasMiddleware
{
    public function __construct(public ReceivesServices $receivesServices)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:form-receive-read'),
            new Middleware('can:form-receive-create', only: ['create', 'store']),
            new Middleware('can:form-receive-edit', only: ['edit', 'update']),
            new Middleware('can:form-receive-delete', only: ['destroy']),
        ];
    }


    public function index()
    {
        $results = $this->receivesServices->getAllReceives();
        $receives=$results->data;

        $trash = $this->receivesServices->trashesCount();
        $trashCount = $trash->data;

        return view('form::pages.admin.receives.index', compact('receives' ,'trashCount'));
    }



    public function create()
    {
        abort(404);
    }


    public function store(Request $request): RedirectResponse
    {
        abort(404);
    }


    public function show(FormReceive $receive)
    {
        abort(404);
    }


    public function edit(FormReceive $receive)
    {
        $this->receivesServices->markAsReadReceive($receive);
        return view('form::pages.admin.receives.edit', compact('receive'));
    }


    public function update(UpdateFormReceiveRequest $request , FormReceive $receive): RedirectResponse
    {
        $result = $this->receivesServices->changeReceive($request->validated(), $receive);
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.edit')->routeParams($receive)->go();
    }


    public function destroy(FormReceive $receive)
    {
        $result = $this->receivesServices->destroyReceive($receive);
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.index')->go();
    }
}
