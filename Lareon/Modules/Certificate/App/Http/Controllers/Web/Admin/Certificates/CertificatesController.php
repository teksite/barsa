<?php

namespace Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Certificates;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Certificate\App\Http\Controllers\Controller;
use Lareon\Modules\Certificate\App\Http\Requests\Admin\NewCertificateRequest;
use Lareon\Modules\Certificate\App\Http\Requests\Admin\UpdateCertificateRequest;
use Lareon\Modules\Certificate\App\Logic\CertificateLogic;
use Lareon\Modules\Certificate\App\Models\Certificate;
use Teksite\Lareon\Facade\WebResponse;

class CertificatesController extends Controller implements HasMiddleware
{
    public function __construct(public CertificateLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.customer.read'),
            new Middleware('can:admin.customer.create', only: ['create', 'store']),
            new Middleware('can:admin.customer.edit', only: ['edit', 'update']),
            new Middleware('can:admin.customer.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $certificates = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('certificate::admin.pages.certificates.index', compact('certificates', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('certificate::admin.pages.certificates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewCertificateRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.certificates.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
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
        return view('certificate::admin.pages.certificates.edit', compact('certificate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCertificateRequest $request, Certificate $certificate)
    {
        $res = $this->logic->change($request->validated(), $certificate);
        return WebResponse::byResult($res, route('admin.certificates.edit', $certificate))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certificate $certificate)
    {
        $res = $this->logic->delete($certificate);
        return WebResponse::byResult($res, route('admin.certificates.index'))->go();
    }
}
