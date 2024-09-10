<?php

namespace Modules\Certificate\Http\Controllers\Web\Admin\Groups;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Certificate\Http\Controllers\Services\GroupCertificatesServices;
use Modules\Certificate\Http\Requests\Admin\NewGroupsRequest;
use Modules\Certificate\Http\Requests\Admin\UpdateGroupsRequest;
use Modules\Certificate\Models\CertificateGroup;
use Modules\Main\Services\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public GroupCertificatesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:certificate-read'),
            new Middleware('can:certificate-create', except: ['index']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = $this->services->getAllGroups();
        $groups = $results->data;

        return view('certificate::pages.admin.groups.index', compact('groups'));
    }


    public function create()
    {
        return redirect()->action('Certificate\Http\Controllers\Web\Admin\Groups\GroupsController@index');
    }


    public function store(NewGroupsRequest $request): RedirectResponse
    {
        $result = $this->services->registerGroup($request->validated());
        return WebResponse::byResult($result, 'admin.certificates.groups.index')->go();
    }

    /**
     * Show the specified resource.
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
        return view('certificate::pages.admin.groups.edit',compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupsRequest $request, CertificateGroup $group): RedirectResponse
    {
        $result = $this->services->changeGroup($request->validated(), $group);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.groups.edit')->routeParams($result->data)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CertificateGroup $group)
    {
        $result = $this->services->destroyGroup($group);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.groups.index')->go();
    }
}
