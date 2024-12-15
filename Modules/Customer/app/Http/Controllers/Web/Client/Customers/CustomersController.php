<?php

namespace Modules\Customer\Http\Controllers\Web\Client\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Main\Traits\Seo\SeoGenerator;

class CustomersController extends Controller
{
    use SeoGenerator;

    public function index()
    {
        $seo = $this->generateSeo([
            'seo_type' => 'CollectionPage',
            'title' => __('customers') . ' - ' . __(config('app.name')),
            'description' => 'برسا نوین رای با ارائه نرم افزارهای مختلف و پشتیبانی مدادم توانسته است نظر بسیاری از شرکت ها را جذب کند',
            'breadcrumb' => [
                config('blog.blog_title') => request()->fullUrl()
            ],
            'listItems' => Customer::query()->latest()->take(10)->get(['id', 'title', 'slug'])->toArray(),
        ]);


        $attributes = CustomerAttributeTitle::all();
        $customers = Customer::all();

        return view('pages.customers.index', compact('customers', 'attributes', 'seo'));
    }


    public function show(Customer $customer)
    {
        if (!$customer->active) abort(404);
        $seo = $customer->generateSeo();
        return view('pages.customers.show', compact('customer' ,'seo'));
    }
}
