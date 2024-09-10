<?php

namespace Modules\Customer\Http\Controllers\Web\Admin\Attributes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Customer\Http\Controllers\Services\AttributesServices;
use Modules\Customer\Http\Requests\Admin\NewAttributeTitleRequest;
use Modules\Customer\Http\Requests\Admin\UpdateAttributeTitleRequest;
use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Main\Services\Facade\WebResponse;

class AttributesController extends Controller implements HasMiddleware
{
    public function __construct(public AttributesServices $services)
{

}
    public static function middleware(): array
    {
        return [
            new Middleware('can:customer-edit'),
        ];
    }

    public function index()
    {
        $result = $this->services->getAllAttributes();
        $attributes=$result->data;

//        $res=$this->services->getAllTrashes();
//        $trashCount=$res->data;


        return view('customer::pages.admin.attributes.index', compact('attributes'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('admin.customers.attributes.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewAttributeTitleRequest $request): RedirectResponse
    {
        $result = $this->services->registerAttribute($request->validated());
        return WebResponse::byResult($result)->go();
    }

    /**
     * Show the specified resource.
     */
    public function show(CustomerAttributeTitle $attribute)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerAttributeTitle $attribute)
    {
        return view('customer::pages.admin.attributes.edit',compact('attribute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttributeTitleRequest $request, CustomerAttributeTitle $attribute): RedirectResponse
    {
        $result = $this->services->changeAttribute($request->validated() ,$attribute);
        return WebResponse::byResult($result)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerAttributeTitle $attribute)
    {
        $result = $this->services->destroyAttribute($attribute);
        return WebResponse::redirect()->byResult($result ,'admin.customers.attributes.index')->go();
    }
}
