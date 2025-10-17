<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Customers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Lareon\Modules\Customer\App\Logic\CustomerLogic;
use Teksite\Lareon\Facade\WebResponse;

class CustomersTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CustomerLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.customer.delete'),
            new Middleware('can:admin.customer.trash', only: ['prune', 'flush']),
        ];
    }

    public function index()
    {
        $pages = $this->logic->getTrashes()->result;
        return view('customer::admin.pages.customers.trash', compact('pages'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.customers.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.customers.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.customers.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.customers.index'))->go();
    }

}
