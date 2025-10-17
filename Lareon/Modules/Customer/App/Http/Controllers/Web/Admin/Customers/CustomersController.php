<?php
namespace Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Customers;


use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Route;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Lareon\Modules\Customer\App\Http\Requests\Admin\NewCustomerRequest;
use Lareon\Modules\Customer\App\Http\Requests\Admin\UpdateCustomerRequest;
use Lareon\Modules\Customer\App\Logic\CustomerLogic;
use Lareon\Modules\Customer\App\Models\Customer;
use Teksite\Lareon\Facade\WebResponse;

class CustomersController extends Controller implements HasMiddleware
{
    public function __construct(public CustomerLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.customer.read'),
            new Middleware('can:admin.customer.create', only: ['create', 'store']),
            new Middleware('can:admin.customer.edit', only: ['edit', 'update']),
            new Middleware('can:admin.customer.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('customer::admin.pages.customers.index', compact('customers','count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer::admin.pages.customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewCustomerRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.customers.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return $customer->path() ?
            $customer->path() : (
            Route::has('customers.index') ?
                route('customers.index') :
                abort(404)
            );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer::admin.pages.customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $res = $this->logic->change($request->validated(), $customer);
        return WebResponse::byResult($res, route('admin.customers.edit', $customer))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $res = $this->logic->delete($customer);
        return WebResponse::byResult($res, route('admin.customers.index'))->go();
    }
}
