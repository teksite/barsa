<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CourseGroupLogic
{
    use TrashMethods;
    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(CourseGroup::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['order'] = CourseGroup::query()->max('order') + 1;
            $group = CourseGroup::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $group;
        });
    }

    public function change(array $inputs, CourseGroup $group)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $group;
        });
    }

    public function delete(CourseGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($group) {
            $group->delete();
        });
    }

    protected function getModelClass(): string
    {
        return CourseGroup::class;
    }


}

