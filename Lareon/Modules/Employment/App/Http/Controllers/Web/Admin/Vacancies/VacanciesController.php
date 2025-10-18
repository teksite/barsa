<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Vacancies;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Http\Requests\Admin\NewVacancyRequest;
use Lareon\Modules\Employment\App\Http\Requests\Admin\UpdateVacancyRequest;
use Lareon\Modules\Employment\App\Logic\VacancyLogic;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Teksite\Lareon\Facade\WebResponse;

class VacanciesController extends Controller implements HasMiddleware
{
    public function __construct(public VacancyLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.vacancy.read'),
            new Middleware('can:admin.vacancy.create', only: ['create', 'store']),
            new Middleware('can:admin.vacancy.edit', only: ['edit', 'update']),
            new Middleware('can:admin.vacancy.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vacancies = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('employment::admin.pages.vacancies.index', compact('vacancies' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employment::admin.pages.vacancies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewVacancyRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.employments.vacancies.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacancy $vacancy)
    {
        return redirect($vacancy->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacancy $vacancy)
    {
        return view('employment::admin.pages.vacancies.edit', compact('vacancy'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVacancyRequest $request, Vacancy $vacancy)
    {
        $res = $this->logic->change($request->validated(), $vacancy);
        return WebResponse::byResult($res, route('admin.employments.vacancies.edit', $vacancy))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        $res = $this->logic->delete($vacancy);
        return WebResponse::byResult($res, route('admin.employments.vacancies.index'))->go();
    }
}
