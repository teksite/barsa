<?php

namespace Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Groups;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Certificate\App\Http\Controllers\Controller;
use Lareon\Modules\Certificate\App\Http\Requests\Admin\NewGroupRequest;
use Lareon\Modules\Certificate\App\Http\Requests\Admin\UpdateGroupRequest;
use Lareon\Modules\Certificate\App\Logic\CertificateGroupLogic;
use Lareon\Modules\Certificate\App\Models\CertificateGroup;
use Teksite\Lareon\Facade\WebResponse;

class CertificateGroupsController extends Controller implements HasMiddleware
{
    public function __construct(public CertificateGroupLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.certificate.read'),
            new Middleware('can:admin.certificate.create', only: ['create', 'store']),
            new Middleware('can:admin.certificate.edit', only: ['edit', 'update']),
            new Middleware('can:admin.certificate.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = $this->logic->get()->result;
        return view('certificate::admin.pages.groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return action('Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Attributes\CertificateGroupsController@index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewGroupRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.certificates.groups.index'))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(CertificateGroup $group)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CertificateGroup $group)
    {
        return view('certificate::admin.pages.groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, CertificateGroup $group)
    {
        $res = $this->logic->change($request->validated(), $group);
        return WebResponse::byResult($res, route('admin.certificates.groups.edit', $group))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CertificateGroup $group)
    {
        $res = $this->logic->delete($group);
        return WebResponse::byResult($res, route('admin.certificates.groups.index'))->go();
    }
}
