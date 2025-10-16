<?php

namespace Modules\Customer\Http\Controllers\Web\Client\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerAttributeTitle;

class CustomersController extends Controller
{

    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page=Page::where('label','customer-index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;

        $attributes = CustomerAttributeTitle::all();
        $customers = Customer::all();

        return view('pages.customers.index', compact('customers', 'attributes', 'seo'));
    }


    public function show(Customer $customer)
    {
        if (!$customer->active) abort(404);

        $seo =$this->seo->generate($customer)->result;
        return view('pages.customers.show', compact('customer' ,'seo'));
    }
}
