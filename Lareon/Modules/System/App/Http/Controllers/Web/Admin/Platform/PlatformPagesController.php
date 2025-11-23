<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Admin\Platform;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Http\Requests\Admin\NewPlatformPageRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\UpdatePlatformPageRequest;
use Lareon\Modules\System\App\Logic\PlatformPageLogic;
use Lareon\Modules\System\App\Models\PlatformPage;
use Teksite\Lareon\Facade\WebResponse;

class PlatformPagesController extends Controller implements HasMiddleware
{
    public function __construct(public PlatformPageLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.software.read'),
            new Middleware('can:admin.software.create', only: ['create', 'store']),
            new Middleware('can:admin.software.edit', only: ['edit', 'update']),
            new Middleware('can:admin.software.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('system::admin.pages.platform.index', compact('pages' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('system::admin.pages.platform.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewPlatformPageRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.platform.pages.edit', ['page'=>$res->result]))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(PlatformPage $page)
    {
        return redirect($page->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlatformPage $page)
    {
        return view('system::admin.pages.platform.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlatformPageRequest $request, PlatformPage $page)
    {
        $res = $this->logic->change($request->validated(), $page);
        return WebResponse::byResult($res, route('admin.platform.pages.edit', $page))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlatformPage $page)
    {
        $res = $this->logic->delete($page);
        return WebResponse::byResult($res, route('admin.platform.pages.index'))->go();
    }
}
