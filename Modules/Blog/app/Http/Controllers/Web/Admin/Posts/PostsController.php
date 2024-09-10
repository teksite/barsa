<?php

namespace Modules\Blog\Http\Controllers\Web\Admin\Posts;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Blog\Http\Controllers\Services\PostsServices;
use Modules\Blog\Http\Requests\Admin\NewPostRequest;
use Modules\Blog\Http\Requests\Admin\UpdatePostRequest;
use Modules\Blog\Models\Post;
use Modules\Main\Services\Facade\WebResponse;

class PostsController extends Controller implements HasMiddleware
{
    public function __construct(public PostsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:post-read'),
            new Middleware('can:post-create', only: ['create', 'store']),
            new Middleware('can:post-edit', only: ['edit', 'update']),
            new Middleware('can:post-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllPosts();
        $posts = $results->data;

        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;

        return view('blog::pages.admin.posts.index', compact('posts', 'trashCount'));
    }


    public function create()
    {
        return view('blog::pages.admin.posts.create');
    }


    public function store(NewPostRequest $request): RedirectResponse
    {
        $result = $this->services->registerPost($request->validated());
        return WebResponse::byResult($result, 'admin.posts.edit')->routeParams($result->data)->go();
    }


    public function show(Post $post)
    {
        return redirect($post->path());
    }


    public function edit(Post $post)
    {
        return view('blog::pages.admin.posts.edit', compact('post'));
    }


    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $result = $this->services->changePost($request->validated(), $post);
        return WebResponse::redirect()->byResult($result, 'admin.posts.edit')->routeParams($result->data)->go();
    }


    public function destroy(Post $post)
    {
        $result = $this->services->destroyPost($post);
        return WebResponse::redirect()->byResult($result, 'admin.posts.index')->go();
    }
}
