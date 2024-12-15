<?php

namespace Modules\Customer\Http\Controllers\Web\Admin\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Customer\Http\Logics\CustomersLogic;
use Modules\Customer\Http\Requests\Admin\CustomerRequest;
use Modules\Customer\Models\Customer;
use Modules\Main\Services\Facade\WebResponse;

class CustomersController extends Controller implements HasMiddleware
{
    public function __construct(public CustomersLogic $logic)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:customer-read'),
            new Middleware('can:customer-create', only: ['create', 'store']),
            new Middleware('can:customer-edit', only: ['edit', 'update']),
            new Middleware('can:customer-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $result=$this->logic->getAllCustomers();
        $customers=$result->data;

        $res=$this->logic->trashesCount();
        $trashCount=$res->data;

        return view('customer::pages.admin.customers.index', compact('customers', 'trashCount'));
    }

    public function create()
    {
        return view('customer::pages.admin.customers.create');
    }


    public function store(CustomerRequest $request)
    {
        $result = $this->logic->registerCustomer($request->validated());
        return WebResponse::byResult($result, 'admin.customers.edit')->params($result->data)->go();
    }

    public function show(Customer $customer)
    {
        return $customer->path() ? redirect($customer->path()) :redirect()->route('customers.index');
    }


    public function edit(Customer $customer)
    {
        return view('customer::pages.admin.customers.edit', compact('customer'));
    }


    public function update(CustomerRequest $request, Customer $customer)
    {
        $result = $this->logic->changeCustomer($request->validated(), $customer);
        return WebResponse::redirect()->byResult($result, 'admin.customers.edit')->params($result->data)->go();
    }


    public function destroy(Customer $customer)
    {
        $result = $this->logic->destroyCustomer($customer);
        return WebResponse::redirect()->byResult($result, 'admin.customers.index')->go();
    }
}
