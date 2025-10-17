<?php

namespace Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Certificates;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Certificate\App\Http\Controllers\Controller;
use Lareon\Modules\Customer\App\Logic\CustomerLogic;
use Teksite\Lareon\Facade\WebResponse;

class CertificatesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CustomerLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.customer.delete'),
            new Middleware('can:admin.customer.trash', only: ['prune', 'flush']),

        ];
    }

    public function index()
    {
        $certificates = $this->logic->getTrashes()->result;
        return view('certificate::admin.pages.certificates.trash', compact('certificates'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.certificates.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.certificates.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.certificates.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.certificates.index'))->go();
    }

}
