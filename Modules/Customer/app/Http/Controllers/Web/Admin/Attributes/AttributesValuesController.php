<?php

namespace Modules\Customer\Http\Controllers\Web\Admin\Attributes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Customer\Http\Controllers\Services\AttributesValuesServices;
use Modules\Customer\Http\Requests\Admin\NewAttributeValueRequest;
use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Customer\Models\CustomerAttributeValue;
use Modules\Main\Services\Facade\WebResponse;

class AttributesValuesController extends Controller implements HasMiddleware
{
    public function __construct(public AttributesValuesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:customer-edit'),
        ];
    }

    public function index(CustomerAttributeTitle $attribute)
    {
        $result=$this->services->getAllValue($attribute);
        $values=$result->data;

      //  $res=$this->services->trashesCount();
      //  $trashCount=$res->data;

        return view('customer::pages.admin.attributes.values.index', compact('attribute','values'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CustomerAttributeTitle $attribute)
    {
        return redirect()->route('admin.customers.attributes.values.index' ,$attribute);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewAttributeValueRequest $request , CustomerAttributeTitle $attribute): RedirectResponse
    {
        $result=$this->services->registerValue($request->validated() , $attribute);
        return WebResponse::byResult($result)->go();
    }

    /**
     * Show the specified resource.
     */
    public function show(CustomerAttributeTitle $attribute ,CustomerAttributeValue $value)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerAttributeTitle $attribute ,CustomerAttributeValue $value)
    {
        return view('customer::pages.admin.attributes.values.edit',compact('attribute' ,'value'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewAttributeValueRequest $request ,CustomerAttributeTitle $attribute, CustomerAttributeValue $value): RedirectResponse
    {
        $result = $this->services->changeValue($request->validated() ,$value);
        return WebResponse::byResult($result)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerAttributeTitle $attribute ,CustomerAttributeValue $value)
    {
        $result = $this->services->destrolyValue($value);
        return WebResponse::redirect()->byResult($result ,'admin.customers.attributes.values.index')->routeParams($attribute)->go();
    }
}
