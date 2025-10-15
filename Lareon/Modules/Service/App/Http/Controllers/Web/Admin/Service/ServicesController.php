<?php

namespace Lareon\Modules\Service\App\Http\Controllers\Web\Admin\Service;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Service\App\Http\Controllers\Controller;
use Lareon\Modules\Service\App\Http\Requests\Admin\NewServiceRequest;
use Lareon\Modules\Service\App\Http\Requests\Admin\UpdateServiceRequest;
use Lareon\Modules\Service\App\Logic\ServiceLogic;
use Lareon\Modules\Service\App\Models\Service;
use Teksite\Lareon\Facade\WebResponse;

class ServicesController extends Controller
{

    public function __construct(public ServiceLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.service.read'),
            new Middleware('can:admin.service.create', only: ['create', 'store']),
            new Middleware('can:admin.service.edit', only: ['edit', 'update']),
            new Middleware('can:admin.service.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('service::admin.pages.services.index', compact('services' ,'count' ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service::admin.pages.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewServiceRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.services.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return redirect($service->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('service::admin.pages.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, Service $service)
    {
        $res = $this->logic->change($request->validated(), $service);
        return WebResponse::byResult($res, route('admin.services.edit', $service))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $res = $this->logic->delete($service);
        return WebResponse::byResult($res, route('admin.services.index'))->go();
    }
}
