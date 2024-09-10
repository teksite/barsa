<?php

namespace Modules\Main\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Carbon;
use Modules\Main\Enums\PublishStatusEnum;

class PublishStatusScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if(!request()->routeIs('admin.*'))
            $builder->where('status', PublishStatusEnum::Published);
    }
}
