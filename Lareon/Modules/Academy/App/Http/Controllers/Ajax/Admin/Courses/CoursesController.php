<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Courses;

use Illuminate\Http\Request;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Course;

class CoursesController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $courses=Course::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$courses,
            'status'=>200
        ])->setStatusCode(200);
   }
}
