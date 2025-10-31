<?php

namespace Lareon\Modules\Employment\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Traits\Uploader;
use Lareon\Modules\Employment\App\Events\NewApplicationEvent;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Lareon\Modules\Employment\App\Models\VacancyApplication;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class ApplicationLogic
{
    use TrashMethods ,Uploader;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(VacancyApplication::class, ['name', 'email', 'phone', 'file', 'vacancy_title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $data['name'] = $inputs['name'];
            $data['email'] = $inputs['email'];
            $data['phone'] = $inputs['phone'];
            $data['vacancy_id'] = $inputs['opportunity'];
            $data['vacancy_title'] = Vacancy::find($inputs['opportunity'])?->title ?? null;
            $data['file'] = $this->fileUploader($inputs['file'] , 'cv');
            $data['ip_address'] = request()->ip();

            $application = VacancyApplication::query()->create($data);

            event(new NewApplicationEvent($application));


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

    protected function saveFile($file): string{

    }


}


