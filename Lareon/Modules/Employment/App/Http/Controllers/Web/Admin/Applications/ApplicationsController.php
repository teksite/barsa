<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Applications;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Http\Requests\Admin\UpdateApplicationRequest;
use Lareon\Modules\Employment\App\Logic\ApplicationLogic;
use Lareon\Modules\Employment\App\Models\VacancyApplication;
use Teksite\Lareon\Facade\WebResponse;

class ApplicationsController extends Controller implements HasMiddleware
{
    public function __construct(public ApplicationLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.vacancy.application.read'),
            new Middleware('can:admin.vacancy.application.create', only: ['create', 'store']),
            new Middleware('can:admin.vacancy.application.edit', only: ['edit', 'update']),
            new Middleware('can:admin.vacancy.application.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('employment::admin.pages.applications.index', compact('applications' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->action([self::class, 'index']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return redirect()->action([self::class, 'index']);

    }

    /**
     * Display the specified resource.
     */
    public function show(VacancyApplication $application)
    {
        return redirect($application->showFile());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VacancyApplication $application)
    {
        return view('employment::admin.pages.applications.edit', compact('application'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateApplicationRequest $request, VacancyApplication $application)
    {
        $res = $this->logic->change($request->validated(), $application);
        return WebResponse::byResult($res, route('admin.employments.applications.edit', $application))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VacancyApplication $application)
    {
        $res = $this->logic->delete($application);
        return WebResponse::byResult($res, route('admin.employments.applications.index'))->go();
    }
}
