<?php

namespace Lareon\Modules\Team\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Team\App\Models\Team;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class TeamLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Team::class, ['name' ,'label' , 'phone'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return Team::query()->create($inputs);
        } );
    }

    public function change(array $inputs, Team $team)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $team) {
            $team->update($inputs);
            return $team;
        });
    }

    public function delete(Team $team)
    {
        return app(ServiceWrapper::class)(function () use ($team) {
            $team->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Team::class;
    }


}

