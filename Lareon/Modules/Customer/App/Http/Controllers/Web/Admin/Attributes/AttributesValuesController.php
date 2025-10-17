<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Lareon\Modules\Customer\App\Http\Requests\Admin\NewAttributeValueRequest;
use Lareon\Modules\Customer\App\Http\Requests\Admin\UpdateAttributeTitleRequest;
use Lareon\Modules\Customer\App\Http\Requests\Admin\UpdateAttributeValueRequest;
use Lareon\Modules\Customer\App\Logic\AttributeTitleLogic;
use Lareon\Modules\Customer\App\Logic\AttributeValueLogic;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;
use Lareon\Modules\Customer\App\Models\CustomerAttributeValue;
use Teksite\Lareon\Facade\WebResponse;

class AttributesValuesController extends Controller implements HasMiddleware
{
    public function __construct(public AttributeValueLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.customer.attribute.read'),
            new Middleware('can:admin.customer.attribute.create', only: ['create', 'store']),
            new Middleware('can:admin.customer.attribute.edit', only: ['edit', 'update']),
            new Middleware('can:admin.customer.attribute.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CustomerAttributeTitle $attribute)
    {
        $values = $this->logic->getByAttribute($attribute)->result;
        return view('customer::admin.pages.attributes-values.index', compact('values', 'attribute'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CustomerAttributeTitle $attribute)
    {
        return action('Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes\AttributesValuesController@create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewAttributeValueRequest $request ,CustomerAttributeTitle $attribute)
    {
        $res = $this->logic->register($attribute ,$request->validated());
        return WebResponse::byResult($res, route('admin.customers.attributes.values.index', $attribute))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerAttributeTitle $attribute)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerAttributeTitle $attribute,CustomerAttributeValue $value)
    {
        return view('customer::admin.pages.attributes-values.edit', compact('attribute' ,'value'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttributeValueRequest $request,CustomerAttributeTitle $attribute, CustomerAttributeValue $value)
    {
        $res = $this->logic->change($request->validated(), $value);
        return WebResponse::byResult($res, route('admin.customers.attributes.values.edit', [$attribute ,$value]))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerAttributeTitle $attribute ,CustomerAttributeValue $value)
    {
        $res = $this->logic->delete($value);
        return WebResponse::byResult($res, route('admin.customers.attributes.values.index',$attribute))->go();
    }
}
