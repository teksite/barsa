<?php

namespace Lareon\Modules\Customer\App\Http\Controllers\Ajax\Admin\Customers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Lareon\Modules\Customer\App\Http\Controllers\Controller;
use Lareon\Modules\Customer\App\Models\Customer;

class CustomersController extends Controller
{

    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $courses=Customer::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$courses,
            'status'=>200
        ])->setStatusCode(200);
    }
}
