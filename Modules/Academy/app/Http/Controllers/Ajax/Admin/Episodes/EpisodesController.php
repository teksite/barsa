<?php

namespace Modules\Academy\Http\Controllers\Ajax\Admin\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academy\Models\Episode;

class EpisodesController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $episodes=Episode::query()->where('title','LIKE',"%$keyword%")->with('course',function ($query){
            return $query->get(['title','id'])->toArray();
        })->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$episodes,
            'status'=>200
        ])->setStatusCode(200);

    }
}
