<?php

namespace Modules\Customer\Http\Controllers\Web\Client\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Main\Traits\Seo\SeoGenerator;

class CustomersController extends Controller
{
    use SeoGenerator;
    public function index(): View
    {
        $seo =$this->generateSeo([
            'seo_type'=>'CollectionPage',
            'title'=>__('customers') . ' - ' .config('app.name'),
            'description'=>'برسا نوین رای با ارائه نرم افزارهای مختلف و پشتیبانی مدادم توانسته است نظر بسیاری از شرکت ها را جذب کند',
            'breadcrumb'=>[
                config('blog.blog_title')=>request()->fullUrl()
            ],
            'listItems'=>Customer::query()->latest()->take(10)->get(['id','title','slug'])->toArray(),
        ]);


        $attributes=CustomerAttributeTitle::all();
        $customers=Customer::all();

        return view('pages.customers.index',compact('customers' ,'attributes' , 'seo'));
    }


    public function show(Customer $customer): View
    {
        if(!$customer->active) abort(404);
        return view('pages.customers.show', compact('customer'));
    }

}
