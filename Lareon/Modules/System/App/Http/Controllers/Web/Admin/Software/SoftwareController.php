<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Admin\Software;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Http\Requests\Admin\NewSoftwareRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\UpdateSoftwareRequest;
use Lareon\Modules\System\App\Logic\SoftwareLogic;
use Lareon\Modules\System\App\Models\Software;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Lareon\Facade\WebResponse;

class SoftwareController extends Controller implements HasMiddleware
{
    public function __construct(public SoftwareLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.software.read'),
            new Middleware('can:admin.software.create', only: ['create', 'store']),
            new Middleware('can:admin.software.edit', only: ['edit', 'update']),
            new Middleware('can:admin.software.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Solution $solution)
    {

        $software = $this->logic->getBySolution($solution)->result;
        $count = $this->logic->trashCount()->result;

        return view('system::admin.pages.software.index', compact('solution','software', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Solution $solution)
    {
        return view('system::admin.pages.software.create', compact('solution'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewSoftwareRequest $request, Solution $solution)
    {
        $res = $this->logic->registerBySolution($request->validated() , $solution);
        return WebResponse::byResult($res, route('admin.system.solutions.software.edit', ['solution'=>$solution , 'software'=>$res->result]))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Solution $solution, Software $software)
    {
        return redirect($solution->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Solution $solution, Software $software)
    {

        return view('system::admin.pages.software.edit', compact('solution','software','solution'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSoftwareRequest $request, Solution $solution,Software $software)
    {
        $res = $this->logic->change($request->validated(), $software);
        return WebResponse::byResult($res, route('admin.system.solutions.software.edit', [$solution, $software]))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solution $solution,Software $software)
    {
        $res = $this->logic->delete($solution);
        return WebResponse::byResult($res, route('admin.system.solutions.software.index',$solution))->go();
    }
}
