<?php

namespace Modules\Blog\Http\Controllers\Web\Admin\Posts;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Blog\Http\Controllers\Services\PostsServices;
use Modules\Main\Services\Facade\WebResponse;

class PostsTrashController extends Controller implements HasMiddleware
{
    public function __construct(public PostsServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:post-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $posts=$res->data;

        return view('blog::pages.admin.posts.trash',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.posts.trash.index')->go();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.posts.trash.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.posts.index')->go();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.posts.index')->go();
    }


}
