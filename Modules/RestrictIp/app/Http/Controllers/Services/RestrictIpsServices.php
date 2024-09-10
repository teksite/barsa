<?php

namespace Modules\RestrictIp\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\RestrictIp\Models\BlockedIp;


class RestrictIpsServices
{
     //use HasTrash;
     //const model = Module::class;

    public function getAllBlockedIps()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(BlockedIp::class ,['ip_address']);
        });
    }

    public function registerBlockedIp(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => BlockedIp::query()->create($inputs));
    }

    public function destroyBlockedIp(BlockedIp $blockedIp)
    {
        return app(ServiceWrapper::class)(fn()=>$blockedIp->delete());
    }

}
