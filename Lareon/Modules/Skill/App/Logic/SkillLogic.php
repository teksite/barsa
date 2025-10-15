<?php

namespace Lareon\Modules\Skill\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Skill\App\Models\Skill;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class SkillLogic
{
    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Skill::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $input)
    {
        return app(ServiceWrapper::class)(function () use ($input) {
            return Skill::query()->create($input);
        });
    }

    public function change(array $input, Skill $skill)
    {
        return app(ServiceWrapper::class)(function () use ($input, $skill) {
            $skill->update($input);
            return $skill;
        });
    }

    public function delete(Skill $skill)
    {
        return app(ServiceWrapper::class)(function () use ($skill) {
            $skill->delete();
        });
    }
}


