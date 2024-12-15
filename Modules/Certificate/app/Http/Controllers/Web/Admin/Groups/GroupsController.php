<?php

namespace Modules\Certificate\Http\Controllers\Web\Admin\Groups;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Certificate\Http\Logics\GroupsLogic;
use Modules\Certificate\Http\Requests\Admin\GroupRequest;
use Modules\Certificate\Models\CertificateGroup;
use Modules\Main\Services\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public GroupsLogic $logic)
    {

    }


    public static function middleware(): array
    {
        return [
            new Middleware('can:certificate-group-edit'),
        ];
    }


    public function index()
    {
        $results = $this->logic->getAllGroups();
        $groups = $results->data;

        return view('certificate::pages.admin.groups.index', compact('groups'));
    }


    public function create()
    {
        abort(404);
    }


    public function store(GroupRequest $request)
    {
        $result = $this->logic->registerGroup($request->validated());
        return WebResponse::byResult($result, 'admin.certificates.groups.index')->go();
    }

    public function show(CertificateGroup $group)
    {
        abort(404);
    }


    public function edit(CertificateGroup $group)
    {
        return view('certificate::pages.admin.groups.edit',compact('group'));
    }


    public function update(GroupRequest $request, CertificateGroup $group)
    {
        $result = $this->logic->changeGroup($request->validated(), $group);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.groups.edit')->params($group)->go();
    }


    public function destroy(CertificateGroup $group)
    {
        $result = $this->logic->destroyGroup($group);
        return WebResponse::redirect()->byResult($result, 'admin.certificates.groups.index')->go();
    }
}
