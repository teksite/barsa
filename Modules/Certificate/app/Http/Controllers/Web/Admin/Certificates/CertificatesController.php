<?php

namespace Modules\Certificate\Http\Controllers\Web\Admin\Certificates;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Certificate\Http\Logics\CertificatesLogic;
use Modules\Certificate\Http\Requests\Admin\CertificateRequest;
use Modules\Certificate\Models\Certificate;
use Modules\Main\Services\Facade\WebResponse;

class CertificatesController extends Controller implements HasMiddleware
{
    public function __construct(public CertificatesLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:certificate-read'),
            new Middleware('can:certificate-create', only: ['create', 'store']),
            new Middleware('can:certificate-edit', only: ['edit', 'update']),
            new Middleware('can:certificate-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->logic->getAllCertificates();
        $certificates = $results->data;

        $res=$this->logic->trashesCount();
        $trashCount=$res->data;

        return view('certificate::pages.admin.certificates.index', compact('certificates','trashCount'));
    }


    public function create()
    {
        return view('certificate::pages.admin.certificates.create');
    }


    public function store(CertificateRequest $request)
    {
        $result = $this->logic->registerCertificate($request->validated());
        return WebResponse::byResult($result, 'admin.certificates.edit')->params($result->data)->go();
    }

    public function show(Certificate $certificate)
    {
        abort(404);
    }


    public function edit(Certificate $certificate)
    {
        return view('certificate::pages.admin.certificates.edit',compact('certificate'));
    }


    public function update(CertificateRequest $request, Certificate $certificate)
    {
        $result = $this->logic->changeCertificate($request->validated(), $certificate);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.edit')->params($certificate)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certificate $certificate)
    {
        $result = $this->logic->destroyCertificate($certificate);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.index')->go();
    }
}
