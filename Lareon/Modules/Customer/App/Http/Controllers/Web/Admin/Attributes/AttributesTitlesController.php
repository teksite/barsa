<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Lareon\Modules\Customer\App\Http\Requests\Admin\NewAttributeTitleRequest;
use Lareon\Modules\Customer\App\Http\Requests\Admin\UpdateAttributeTitleRequest;
use Lareon\Modules\Customer\App\Logic\AttributeTitleLogic;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;
use Teksite\Lareon\Facade\WebResponse;

class AttributesTitlesController extends Controller implements HasMiddleware
{
    public function __construct(public AttributeTitleLogic $logic)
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
    public function index()
    {
        $attributes = $this->logic->get()->result;
        return view('customer::admin.pages.attributes.index', compact('attributes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return action('Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes\AttributesTitlesController@create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewAttributeTitleRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.customers.attributes.index'))->go();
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
    public function edit(CustomerAttributeTitle $attribute)
    {
        return view('customer::admin.pages.attributes.edit', compact('attribute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttributeTitleRequest $request, CustomerAttributeTitle $attribute)
    {
        $res = $this->logic->change($request->validated(), $attribute);
        return WebResponse::byResult($res, route('admin.customers.attributes.edit', $attribute))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerAttributeTitle $attribute)
    {
        $res = $this->logic->delete($attribute);
        return WebResponse::byResult($res, route('admin.customers.attributes.index'))->go();
    }
}
