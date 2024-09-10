<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\CachesServices;
use Modules\Main\Http\Requests\Admin\CacheRequest;
use Modules\Main\Services\Facade\WebResponse;

class CachesController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }

    public function __construct(public CachesServices $cachesServices)
    {
    }

    public function index()
    {
        return view('main::pages.admin.settings.caches');
    }


    public function save(CacheRequest $request)
    {
        $result =  $this->cachesServices->saveCache($request->validated());
        return WebResponse::byResult($result, 'admin.settings.caches.index', successMessage:__(":type caching is done" ,['type'=>$request->validated()['type']]))->go();

    }


    public function destroy(CacheRequest $request)
    {
        $result =  $this->cachesServices->destroyCache($request->validated());
        return WebResponse::byResult($result, 'admin.settings.caches.index',successMessage: __("clearing :type clear is done" ,['type'=>$request->validated()['type']]))->go();
    }
}
