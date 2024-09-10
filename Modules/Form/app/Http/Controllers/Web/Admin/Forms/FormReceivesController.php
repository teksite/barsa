<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Forms;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\FormReceivesServices;
use Modules\Form\Http\Requests\Admin\UpdateFormReceiveRequest;
use Modules\Form\Models\Form;
use Modules\Form\Models\FormReceive;
use Modules\Main\Services\Facade\WebResponse;

class FormReceivesController extends Controller
{
    public function __construct(public FormReceivesServices $receivesServices)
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

    public function index(Form $form)
    {
        $results = $this->receivesServices->getAllReceives($form);
        $receives=$results->data;

        $trash = $this->receivesServices->trashesCount($form);
        $trashCount = $trash->data;



        return view('form::pages.admin.forms.receives.index', compact('receives' ,'form' ,'trashCount'));
    }


    public function create(Form $form)
    {
        abort(404);
    }


    public function store(Form $form ,Request $request): RedirectResponse
    {
        abort(404);
    }

    public function show(Form $form ,FormReceive $receive)
    {
        abort(404);
    }

    public function edit(Form $form ,FormReceive $receive)
    {
        $this->receivesServices->markAsReadReceive($receive);
        return view('form::pages.admin.forms.receives.edit', compact('form', 'receive'));
    }


    public function update(UpdateFormReceiveRequest $request , Form $form , FormReceive $receive): RedirectResponse
    {
        $result = $this->receivesServices->changeReceive($request->validated(), $receive);
        return WebResponse::redirect()->byResult($result, 'admin.forms.receives.index')->routeParams($receive)->go();
    }


    public function destroy(Form $form ,FormReceive $receive)
    {
            $result = $this->receivesServices->destroyReceive($receive);
            return WebResponse::redirect()->byResult($result, 'admin.forms.receives.index')->routeParams($form)->go();
    }
}
