<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Receives;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Form\Http\Controllers\Services\ReceivesServices;
use Modules\Form\Models\Form;
use Modules\Main\Services\Facade\WebResponse;

class ReceivesTrashController extends Controller  implements HasMiddleware
{
    public function __construct(public ReceivesServices $receivesServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:form-receive-delete'),
        ];
    }
    public function index()
    {
        $res =$this->receivesServices->getAllTrashes();
        $receives=$res->data;

        return view('form::pages.admin.receives.trash',compact('receives' ));
    }

    /**
     * restore one instance from trash
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->receivesServices->restoreOne($id);
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.trash.index')->go();
    }

    /**
     * delete one instance from DB
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->receivesServices->deleteOne($id);
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.trash.index')->go();
    }

    /**
     *  restore all instances.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->receivesServices->restoreAll();
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.index')->go();
    }

    /**
     * delete all instances.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->receivesServices->deleteAll();
        return WebResponse::redirect()->byResult($result, 'admin.forms.all.receives.index')->go();
    }


}
