<?php

namespace Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Posts;

use Illuminate\Http\Request;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Lareon\Modules\Blog\App\Models\Post;

class PostsController extends Controller
{
    public function get(Request $request)
    {
        $request->validate([
            'title'=>['string','required'],
        ]);

        $keyword=$request->title;

        $posts=Post::query()->where('title','LIKE',"%$keyword%")->get(['title','id'])->toArray();
        return response()->json([
            'message'=>null,
            'result'=>'success',
            'data'=>$posts,
            'status'=>200
        ])->setStatusCode(200);
    }
}
