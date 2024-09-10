<?php

namespace Modules\Customer\Http\Controllers\Web\Admin\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Customer\Http\Controllers\Services\CustomersServices;
use Modules\Customer\Http\Requests\Admin\NewCustomerRequest;
use Modules\Customer\Http\Requests\Admin\UpdateCustomerRequest;
use Modules\Customer\Models\Customer;
use Modules\Main\Services\Facade\WebResponse;

class CustomersController extends Controller implements HasMiddleware
{
    public function __construct(public CustomersServices $services)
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
        $result=$this->services->getAllCustomers();
        $customers=$result->data;

        $res=$this->services->trashesCount();
        $trashCount=$res->data;

        return view('customer::pages.admin.customers.index', compact('customers', 'trashCount'));
    }

    public function create()
    {
        return view('customer::pages.admin.customers.create');
    }


    public function store(NewCustomerRequest $request): RedirectResponse
    {
        $result = $this->services->registerCustomer($request->validated());
        return WebResponse::byResult($result, 'admin.customers.edit')->routeParams($result->data)->go();
    }

    public function show(Customer $customer)
    {
        return redirect($customer->path());
    }


    public function edit(Customer $customer)
    {
        return view('customer::pages.admin.customers.edit', compact('customer'));
    }


    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $result = $this->services->changeCustomer($request->validated(), $customer);
        return WebResponse::redirect()->byResult($result, 'admin.customers.edit')->routeParams($result->data)->go();
    }


    public function destroy(Customer $customer)
    {
        $result = $this->services->destroyCustomer($customer);
        return WebResponse::redirect()->byResult($result, 'admin.customers.index')->go();
    }
}
