<?php

namespace Lareon\Modules\Blog\App\Http\Controllers\Web\Admin\Posts;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Lareon\Modules\Blog\App\Http\Requests\Admin\NewImportantPostRequest;
use Lareon\Modules\Blog\App\Http\Requests\Admin\UpdateImportantPostRequest;
use Lareon\Modules\Blog\App\Logic\ImportantPostLogic;
use Lareon\Modules\Blog\App\Logic\PostLogic;
use Lareon\Modules\Blog\App\Models\ImportantPost;
use Teksite\Lareon\Facade\WebResponse;

class ImportantPostController extends Controller implements HasMiddleware
{
    public function __construct(public ImportantPostLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin'),

        ];
    }
    public function index()
    {
        $posts=$this->logic->get()->result;
        return view('blog::admin.pages.posts.pinned', compact('posts'));
    }

    public function store(NewImportantPostRequest $request)
    {

        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.blog.pinned.index'))->go();
    }

    public function update(UpdateImportantPostRequest $request)
    {

        $res = $this->logic->change($request->validated());
        return WebResponse::byResult($res, route('admin.blog.pinned.index'))->go();
    }
}
