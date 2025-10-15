<?php

namespace Lareon\Modules\Craft\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\CMS\App\Events\CreateOrUpdateInstanceEvent;
use Lareon\Modules\Craft\App\Models\Group;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class PortfolioGroupLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Group::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $group = Group::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
//            $group->assignTags($inputs['tags'] ?? null);
            return $group;
        });
    }

    public function change(array $inputs, Group $group)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
//            $group->assignTags($inputs['tags'] ?? null);
            return $group;
        });
    }

    public function delete(Group $group)
    {
        return app(ServiceWrapper::class)(function () use ($group) {
            $group->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Group::class;
    }


}

