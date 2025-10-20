<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\CourseGroups;

use Illuminate\Http\Request;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\CourseGroup;

class GroupsController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $courses=CourseGroup::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$courses,
            'status'=>200
        ])->setStatusCode(200);
    }
}
