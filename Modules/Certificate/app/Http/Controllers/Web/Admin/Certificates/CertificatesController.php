<?php

namespace Modules\Certificate\Http\Controllers\Web\Admin\Certificates;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Certificate\Http\Controllers\Services\CertificatesServices;
use Modules\Certificate\Http\Requests\Admin\NewCertificateRequest;
use Modules\Certificate\Http\Requests\Admin\UpdateCertificateRequest;
use Modules\Certificate\Http\Requests\Admin\UpdateGroupsRequest;
use Modules\Certificate\Models\Certificate;
use Modules\Main\Services\Facade\WebResponse;

class CertificatesController extends Controller implements HasMiddleware
{
    public function __construct(public CertificatesServices $services)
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

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = $this->services->getAllCertificates();
        $certificates = $results->data;

        $res=$this->services->trashesCount();
        $trashCount=$res->data;

        return view('certificate::pages.admin.certificates.index', compact('certificates','trashCount'));
    }


    public function create()
    {
        return view('certificate::pages.admin.certificates.create');
    }


    public function store(NewCertificateRequest $request): RedirectResponse
    {
        $result = $this->services->registerCertificate($request->validated());
        return WebResponse::byResult($result, 'admin.certificates.edit')->routeParams($result->data)->go();
    }

    /**
     * Show the specified resource.
     */
    public function show(Certificate $certificate)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Certificate $certificate)
    {
        return view('certificate::pages.admin.certificates.edit',compact('certificate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $result = $this->services->changeCertificate($request->validated(), $certificate);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.edit')->routeParams($result->data)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certificate $certificate)
    {
        $result = $this->services->destroyCertificate($certificate);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.index')->go();
    }
}
