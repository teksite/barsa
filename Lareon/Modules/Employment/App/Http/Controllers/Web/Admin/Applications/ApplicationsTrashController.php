<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Applications;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Logic\ApplicationLogic;
use Teksite\Lareon\Facade\WebResponse;

class ApplicationsTrashController extends Controller implements HasMiddleware
{
    public function __construct(public ApplicationLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('admin.vacancy.application.delete'),
            new Middleware('admin.vacancy.application.trash', only: ['prune', 'flush']),

        ];
    }

    public function index()
    {
        $applications = $this->logic->getTrashes()->result;
        return view('employment::admin.pages.applications.trash', compact('applications'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.employments.applications.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.employments.applications.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.employments.applications.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.employments.applications.index'))->go();
    }

}
