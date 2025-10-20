<?php

namespace Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Categories;

use Illuminate\Http\Request;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Lareon\Modules\Blog\App\Models\Category;

class CategoriesController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $courses=Category::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$courses,
            'status'=>200
        ])->setStatusCode(200);
    }
}
