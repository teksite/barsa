<?php

namespace Modules\Customer\Http\Controllers\Web\Admin\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Customer\Http\Logics\CustomersLogic;
use Modules\Main\Services\Facade\WebResponse;

class CustomersTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CustomersLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:customer-delete'),
            new Middleware('can:customer-force-delete' ,only:['prune','flush']),
        ];
    }
    public function index()
    {
        $res =$this->logic->getAllTrashes();
        $customers=$res->data;
        $trash = $this->logic->trashesCount();
        $trashCount = $trash->data;
        return view('customer::pages.admin.customers.trash',compact('customers' ,'trashCount'));
    }



    public function undo($id): RedirectResponse
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, 'admin.customers.trash.index')->go();
    }

    public function prune($id): RedirectResponse
    {
        $result = $this->logic->deleteOne($id);
        return WebResponse::byResult($result, 'admin.customers.trash.index')->go();
    }

    public function restore(): RedirectResponse
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, 'admin.customers.index')->go();
    }


    public function flush(): RedirectResponse
    {
        $result = $this->logic->deleteAll();
        return WebResponse::byResult($result, 'admin.customers.index')->go();
    }

}
