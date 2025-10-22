<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Web\Client\Customers;

use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Lareon\Modules\Customer\App\Models\Customer;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;


class CustomersController extends Controller
{

    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page = Page::where('label', 'customer-index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;


        $customers = Customer::all();
        $attributes =CustomerAttributeTitle::query()->with('values')->get();

        return view('pages.customers.index', compact('customers', 'attributes', 'seo' ,'page'));
    }


    public function show(Customer $customer)
    {
        if (!$customer->active) abort(404);

        $seo = $this->seo->generate($customer)->result;
        return view('pages.customers.show', compact('customer', 'seo'));
    }

    private function attributes(bool $detach = false)
    {

        if ($detach) Cache::forget('allCustomersAttributes');

        if (Cache::has('allCustomersAttributes')) {
            Cache::put('allCustomersAttributes' ,CustomerAttributeTitle::query()->with('values')->get(), now()->addMonths(6));
        }
        return Cache::get('allCustomersAttributes');
    }

}
