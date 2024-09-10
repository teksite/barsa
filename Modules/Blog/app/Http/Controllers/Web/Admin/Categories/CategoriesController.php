<?php

namespace Modules\Blog\Http\Controllers\Web\Admin\Categories;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Blog\Http\Controllers\Services\CategoriesServices;
use Modules\Blog\Http\Requests\Admin\NewCategoryRequest;
use Modules\Blog\Http\Requests\Admin\UpdateCategoryRequest;
use Modules\Blog\Models\Article;
use Modules\Blog\Models\Category;
use Modules\Main\Services\Facade\WebResponse;

class CategoriesController extends Controller implements HasMiddleware
{
    public function __construct(public CategoriesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:post-category-read'),
            new Middleware('can:post-category-create', only: ['create', 'store']),
            new Middleware('can:post-category-edit', only: ['edit', 'update']),
            new Middleware('can:post-category-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllCategories();
        $categories = $results->data;
        return view('blog::pages.admin.categories.index', compact('categories'));
    }

    public function create()
    {

        $results = $this->services->getTreeCategories();
        $categories = $results->data;
        return view('blog::pages.admin.categories.create', compact('categories'));
    }



    public function store(NewCategoryRequest $request): RedirectResponse
    {
        $result = $this->services->registerCategory($request->validated());
        return WebResponse::byResult($result, 'admin.posts.categories.edit')->routeParams($result->data)->go();
    }



    public function show(Category $category)
    {
        abort(404);
    }


    public function edit(Category $category)
    {
        $results = $this->services->getTreeCategories();
        $categories = $results->data;
        return view('blog::pages.admin.categories.edit', compact('category', 'categories'));

    }



    public function update(UpdateCategoryRequest $request , Category $category): RedirectResponse
    {
        $result = $this->services->changeCategory($request->validated(), $category);
        return WebResponse::redirect()->byResult($result, 'admin.posts.categories.edit')->routeParams($result->data)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $result = $this->services->destroyCategory($category);
        return WebResponse::redirect()->byResult($result, 'admin.posts.categories.index')->routeParams($result->data)->go();
    }
}
