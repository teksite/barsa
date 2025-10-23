<?php

namespace Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Annotations;

use Illuminate\Http\Request;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Lareon\Modules\Blog\App\Models\Annotation;

class AnnotationsController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $annotations=Annotation::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$annotations,
            'status'=>200
        ])->setStatusCode(200);
    }
}
