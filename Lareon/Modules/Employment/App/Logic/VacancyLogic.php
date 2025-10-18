<?php

namespace Lareon\Modules\Employment\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class VacancyLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Vacancy::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $vacancy = Vacancy::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $vacancy->assignTags($inputs['tags'] ?? null);
//            $vacancy->saveSeo($inputs['seo'] ?? []);
            return $vacancy;
        });
    }

    public function change(array $inputs, Vacancy $vacancy)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $vacancy) {
            $vacancy->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $vacancy->assignTags($inputs['tags'] ?? null);
//            $vacancy->saveSeo($inputs['seo'] ?? []);
            return $vacancy;
        });
    }

    public function delete(Vacancy $vacancy)
    {
        return app(ServiceWrapper::class)(function () use ($vacancy) {
//            $vacancy->deactiveSeo();
            $vacancy->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Vacancy::class;
    }


}


