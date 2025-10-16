<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Ajax\Admin\Catalogs;

use CustomerLogic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Modules\Customer\Models\Customer;

class CustomersController extends Controller
{
    public function __construct(public CustomerLogic $logic)
    {
    }

    public function index(Request $request)
    {
        $validated=Validator::make($request->all() ,['title'=>'required|string'])->validate();
        $result = $this->logic->find($validated);
        return JsonResponse::response()->byResult($result)->reply();
    }
}
