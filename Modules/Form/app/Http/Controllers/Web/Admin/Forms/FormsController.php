<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Forms;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\FormsServices;
use Modules\Form\Http\Requests\Admin\NewFormRequest;
use Modules\Form\Http\Requests\Admin\UpdateFormRequest;
use Modules\Form\Models\Form;
use Modules\Main\Services\Facade\WebResponse;

class FormsController extends Controller
{
    public function __construct(public FormsServices $formsServices)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:form-read'),
            new Middleware('can:form-create', only: ['create', 'store']),
            new Middleware('can:form-edit', only: ['edit', 'update']),
            new Middleware('can:form-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->formsServices->getAllForms();
        $forms = $results->data;
        return view('form::pages.admin.forms.index', compact('forms'));
    }


    public function create()
    {
        return view('form::pages.admin.forms.create');
    }


    public function store(NewFormRequest $request): RedirectResponse
    {
        $result = $this->formsServices->registerForm($request->validated());
        return WebResponse::byResult($result, 'admin.forms.edit')->routeParams($result->data)->go();
    }


    public function show(Form $form)
    {
        abort(404);
    }


    public function edit(Form $form)
    {
        return view('form::pages.admin.forms.edit', compact('form'));
    }


    public function update(UpdateFormRequest $request, Form $form): RedirectResponse
    {
        $result = $this->formsServices->changeForm($request->validated(), $form);
        return WebResponse::redirect()->byResult($result, 'admin.forms.edit')->routeParams($result->data)->go();
    }

    public function destroy(Form $form)
    {
        $result = $this->formsServices->destroyForm($form);
        return WebResponse::redirect()->byResult($result, 'admin.forms.index')->go();
    }
}
