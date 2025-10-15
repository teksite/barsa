<?php

namespace Lareon\Modules\Craft\App\Logic;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\CMS\App\Events\CreateOrUpdateInstanceEvent;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Craft\App\Models\Group;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class PortfolioLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Portfolio::class, ['title'], ...$fetchData);
        });
    }

    public function getByGroup(Group $group, mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($group, $fetchData) {
            return app(FetchDataService::class)($group->portfolios(), ['title'], ...$fetchData);
        });
    }
    public function getByUser(User|Authenticatable $user, mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($user, $fetchData) {
            return app(FetchDataService::class)($user->portfolios(), ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs, ?Group $group = null)
    {
        return app(ServiceWrapper::class)(function () use ($group, $inputs) {
            $inputs['group_id'] = $inputs['group_id'] ?? $group->id;
            $portfolio = Portfolio::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $portfolio->assignTags($inputs['tags'] ?? null);
            return $portfolio;
        });
    }

    public function change(array $inputs, Portfolio $portfolio, ?Group $group = null)
    {

        return app(ServiceWrapper::class)(function () use ($group, $inputs, $portfolio) {
            $inputs['group_id'] = $inputs['group_id'] ?? $group->id;
            $portfolio->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $portfolio->assignTags($inputs['tags'] ?? null);
            return $portfolio;
        });
    }

    public function delete(Portfolio $portfolio)
    {
        return app(ServiceWrapper::class)(function () use ($portfolio) {
            $portfolio->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Portfolio::class;
    }


}

