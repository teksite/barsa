<?php

namespace Modules\Blog\Http\Controllers\Web\Admin\Articles;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Blog\Http\Controllers\Services\ArticlesServices;
use Modules\Main\Services\Facade\WebResponse;

class ArticlesTrashController extends Controller  implements HasMiddleware
{
    public function __construct(public ArticlesServices $services)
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
        $articles=$res->data;

        return view('blog::pages.admin.articles.trash',compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.articles.trash.index')->go();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.articles.trash.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.articles.index')->go();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.articles.index')->go();
    }


}
