<?php

namespace Modules\Blog\Http\Controllers\Web\Admin\Articles;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Blog\Http\Controllers\Services\ArticlesServices;
use Modules\Blog\Http\Requests\Admin\NewArticleRequest;
use Modules\Blog\Http\Requests\Admin\UpdateArticleRequest;
use Modules\Blog\Models\Article;
use Modules\Main\Services\Facade\WebResponse;

class ArticlesController extends Controller implements HasMiddleware
{
    public function __construct(public ArticlesServices $services)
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
        $results = $this->services->getAllArticles();
        $articles = $results->data;
        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;
        return view('blog::pages.admin.articles.index', compact('articles', 'trashCount'));
    }


    public function create()
    {
        return view('blog::pages.admin.articles.create');
    }


    public function store(NewArticleRequest $request): RedirectResponse
    {
        $result = $this->services->registerArticle($request->validated());
        return WebResponse::byResult($result, 'admin.articles.edit')->routeParams($result->data)->go();
    }


    public function show(Article $article)
    {
        abort(404);
    }


    public function edit(Article $article)
    {
        return view('blog::pages.admin.articles.edit', compact('article'));
    }


    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $result = $this->services->changeArticle($request->validated(), $article);
        return WebResponse::redirect()->byResult($result, 'admin.articles.edit')->routeParams($result->data)->go();
    }


    public function destroy(Article $article)
    {
        $result = $this->services->destroyArticle($article);
        return WebResponse::redirect()->byResult($result, 'admin.articles.index')->go();
    }
}
