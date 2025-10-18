<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Vacancies;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Logic\VacancyLogic;
use Teksite\Lareon\Facade\WebResponse;

class VacanciesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public VacancyLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('admin.vacancy.vacancy.delete'),
            new Middleware('admin.vacancy.vacancy.trash', only: ['prune', 'flush']),

        ];
    }

    public function index()
    {
        $vacancies = $this->logic->getTrashes()->result;
        return view('employment::admin.pages.vacancies.trash', compact('vacancies'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.employments.vacancies.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.employments.vacancies.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.employments.vacancies.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.employments.vacancies.index'))->go();
    }

}
