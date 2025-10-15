<?php

namespace Lareon\Modules\Service\App\Http\Controllers\Web\Admin\Service;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Lareon\Modules\Service\App\Logic\ServiceLogic;
use Teksite\Lareon\Facade\WebResponse;

class ServicesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public ServiceLogic $logic)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.service.delete'),
            new Middleware('can:admin.service.trash' ,only:['prune','flush']),
        ];
    }

    public function index()
    {
        $posts =$this->logic->getTrashes()->result;
        return view('service::admin.pages.services.trash', compact('posts'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.services.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.services.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.services.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.services.index'))->go();
    }

}
