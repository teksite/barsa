<?php

namespace Modules\Academy\Http\Controllers\Ajax\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academy\Models\Course;

class ChaptersController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'course_id'=>['string','required' ,'exists:courses,id'],
        ]);

        $course=Course::query()->find($request->course_id);

        if(!$course)return response()->json([
            'message'=>null,
            'result'=>'filed',
            'data'=>[],
            'status'=>405
        ])->setStatusCode(405);

        $chapters=$course->chapters()->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$chapters,
            'status'=>200
        ])->setStatusCode(200);

    }
}
