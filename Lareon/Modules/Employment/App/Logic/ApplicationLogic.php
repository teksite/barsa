<?php

namespace Lareon\Modules\Employment\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Lareon\Modules\Employment\App\Models\VacancyApplication;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class ApplicationLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(VacancyApplication::class, ['name' ,'email' ,'phone' ,'file' ,'vacancy_title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $application = VacancyApplication::query()->create($inputs);
            return $application;
        });
    }

    public function change(array $inputs, VacancyApplication $application)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $application) {
            $application->update($inputs);
            return $application;
        });
    }

    public function delete(VacancyApplication $application)
    {
        return app(ServiceWrapper::class)(function () use ($application) {
            $application->delete();
        });
    }

    protected function getModelClass(): string
    {
        return VacancyApplication::class;
    }


}


