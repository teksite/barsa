<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Tags;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\TagsServices;
use Modules\Main\Http\Requests\Admin\NewTagRequest;
use Modules\Main\Http\Requests\Admin\UpdateTagRequest;
use Modules\Main\Models\Tag;
use Modules\Main\Services\Facade\WebResponse;

class TagsController extends Controller
{

    public function __construct(public TagsServices $tagsServices)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:tag-read'),
            new Middleware('can:tag-create', only: ['create', 'store']),
            new Middleware('can:tag-edit', only: ['edit', 'update']),
            new Middleware('can:tag-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $res = $this->tagsServices->getAllTags();

        $tags = $res->data;

        return view('main::pages.admin.tags.index', compact('tags'));
    }


    public function create()
    {
        return redirect()->action([TagsController::class,'index']);

    }


    public function store(NewTagRequest $request)
    {
        $result = $this->tagsServices->registerTag($request->validated());

        return WebResponse::byResult($result, 'admin.tags.index')->routeParams($result->data)->go();

    }


    public function show(Tag $tag)
    {
        abort (404);
    }


    public function edit(Tag $tag)
    {
        return view('main::pages.admin.tags.edit', compact('tag'));
    }


    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $result = $this->tagsServices->changeTag($request->validated(), $tag);
        return WebResponse::redirect()->byResult($result, 'admin.tags.edit')->routeParams($result->data)->go();
    }

    public function destroy(Tag $tag)
    {
        $result = $this->tagsServices->destroyTag($tag);
        return WebResponse::redirect()->byResult($result, 'admin.tags.index')->go();

    }


}
