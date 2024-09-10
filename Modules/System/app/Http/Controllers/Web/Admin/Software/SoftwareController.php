<?php

namespace Modules\System\Http\Controllers\Web\Admin\Software;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\System\Http\Controllers\Services\SoftwareServices;
use Modules\System\Http\Requests\Admin\NewSoftwareRequest;
use Modules\System\Http\Requests\Admin\UpdateSoftwareRequest;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

class SoftwareController extends Controller implements HasMiddleware
{
    public function __construct(public SoftwareServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:software-read'),
            new Middleware('can:software-edit', except: ['index']),
        ];
    }
    public function index(Solution $solution)
    {
        $results = $this->services->getAllSoftware($solution);
        $software = $results->data;

        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;

        return view('system::pages.admin.software.index', compact('software','solution','trashCount'));
    }


    public function create(Solution $solution)
    {
        return view('system::pages.admin.software.create',compact('solution'));
    }


    public function store(NewSoftwareRequest $request ,Solution $solution)
    {
        $result = $this->services->registerSoftware($request->validated() ,$solution);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.software.edit')->routeParams([$solution ,$result->data])->go();

    }


    public function show(Solution $solution  , Software $software)
    {
        return redirect($software->path());
    }


    public function edit(Solution $solution , Software $software)
    {
        return view('system::pages.admin.software.edit', compact('solution' ,'software'));
    }


    public function update(UpdateSoftwareRequest $request, Solution $solution ,Software $software): RedirectResponse
    {
        $result = $this->services->changeSoftware($request->validated(), $software);
        return WebResponse::byResult($result, 'admin.solutions.software.edit')->routeParams([$solution ,$software])->go();
    }


    public function destroy(Solution $solution ,Software $software)
    {
        $result = $this->services->destroySoftware($software);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.software.index')->routeParams($solution)->go();
    }
}
