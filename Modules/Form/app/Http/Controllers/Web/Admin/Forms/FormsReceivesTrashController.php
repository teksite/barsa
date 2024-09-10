<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Forms;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\FormReceivesServices;
use Modules\Form\Models\Form;
use Modules\Main\Services\Facade\WebResponse;

class FormsReceivesTrashController extends Controller
{
    public function __construct(public FormReceivesServices $receivesServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:form-receive-delete'),
        ];
    }
    public function index(Form $form)
    {
        $res =$this->receivesServices->getAllTrashes($form);
        $receives=$res->data;

        return view('form::pages.admin.receives.trash',compact('receives' ,'form'));
    }

    /**
     * restore one instance from trash
     */
    public function undo(Form $form ,$id): RedirectResponse
    {
        $result = $this->receivesServices->restoreOneReceive($id);
        return WebResponse::redirect()->byResult($result, 'admin.forms.receives.trash')->routeParams($form)->go();
    }

    /**
     * delete one instance from DB
     */
    public function prune(Form $form ,$id): RedirectResponse
    {
        $result = $this->receivesServices->pruneOneReceive($id);
        return WebResponse::redirect()->byResult($result, 'admin.forms.receives.trash.index')->routeParams($form)->go();
    }

    /**
     *  restore all instances.
     */
    public function restore(Form $form): RedirectResponse
    {
        $result = $this->receivesServices->restoreAllReceives($form);
        return WebResponse::redirect()->byResult($result, 'admin.forms.receives.index')->routeParams($form)->go();
    }

    /**
     * delete all instances.
     */
    public function flush(Form $form): RedirectResponse
    {
        $result = $this->receivesServices->wipeAllReceives($form);
        return WebResponse::redirect()->byResult($result, 'admin.forms.receives.index')->routeParams($form)->go();
    }


}
