<?php

namespace Modules\Academy\Http\Controllers\Ajax\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;

class EpisodesController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $courses=Episode::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$courses,
            'status'=>200
        ])->setStatusCode(200);

    }
}
