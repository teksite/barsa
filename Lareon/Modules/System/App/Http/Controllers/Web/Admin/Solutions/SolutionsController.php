<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Admin\Solutions;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Http\Requests\Admin\NewSolutionRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\UpdateSolutionRequest;
use Lareon\Modules\System\App\Logic\SolutionLogic;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Lareon\Facade\WebResponse;

class SolutionsController extends Controller implements HasMiddleware
{
    public function __construct(public SolutionLogic $logic)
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
    public function index()
    {
        $solutions = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('system::admin.pages.solutions.index', compact('solutions' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('system::admin.pages.solutions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewSolutionRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.system.solutions.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Solution $solution)
    {
        return redirect($solution->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Solution $solution)
    {

        $properties = $solution->properties;

        if (isset($properties['items']) && is_array($properties['items'])) {
            // فقط زمانی اصلاح کن که شکل قدیمی باشه (آرایه از آرایه)
            if (isset($properties['items'][0]) && is_array($properties['items'][0])) {
                $properties['items'] = array_column($properties['items'], 'title');
                $solution->properties = $properties;
                $solution->save();
            }
        }


        return view('system::admin.pages.solutions.edit', compact('solution'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSolutionRequest $request,Solution $solution)
    {

        $res = $this->logic->change($request->validated(), $solution);
        return WebResponse::byResult($res, route('admin.system.solutions.edit', $solution))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solution $solution)
    {
        $res = $this->logic->delete($solution);
        return WebResponse::byResult($res, route('admin.system.solutions.index'))->go();
    }
}
