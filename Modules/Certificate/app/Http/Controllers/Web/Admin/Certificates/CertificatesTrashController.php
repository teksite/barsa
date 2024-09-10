<?php

namespace Modules\Certificate\Http\Controllers\Web\Admin\Certificates;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Certificate\Http\Controllers\Services\CertificatesServices;
use Modules\Main\Services\Facade\WebResponse;

class CertificatesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CertificatesServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:certificate-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $certificates=$res->data;

        return view('certificate::pages.admin.certificates.trash',compact('certificates'));
    }

    /**
     * restore one instance from trash
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.certificates.trash.index')->go();
    }

    /**
     * delete one instance from DB
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.certificates.trash.index')->go();
    }

    /**
     *  restore all instances.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.certificates.index')->go();
    }

    /**
     * delete all instances.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.certificates.index')->go();
    }



}
