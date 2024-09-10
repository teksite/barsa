<?php

namespace Modules\RestrictIp\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\RestrictIp\Models\BlockedIp;

class RestrictIpMiddleWare
{
    private $ipRegex = '/^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/';

    public function handle(Request $request, Closure $next)
    {
        $userIp = $request->ip();


        //config block list
        $this->checkConfigBlackList($userIp);

        return $next($request);
    }


    private function checkConfigBlackList(?string $userIp): void
    {
        $blockedIPs = [];
        foreach (config('restrictip.black') as $item) {
            if (is_string($item) && preg_match($this->ipRegex, $item)) {
                $blockedIPs[] = $item;
            } elseif (is_array($item)) {
                $startIp = $item[0];
                $endIp = $item[1];

                if (preg_match($this->ipRegex, $startIp) && preg_match($this->ipRegex, $endIp)) {

                    $start = min(ip2long($startIp), ip2long($endIp));
                    $end = max(ip2long($startIp), ip2long($endIp));

                    while ($start <= $end) {
                        $blockedIPs[] = long2ip($start);
                        $start++;
                    }
                }
            }
        }
        if (in_array($userIp, $blockedIPs))
            abort(403, __('your access has been limited.'));


        if (BlockedIp::query()->where('ip_address', $userIp)->where('time', '<', now())->exists())
            abort(403, __('your access has been limited.'));


        if (BlockedIp::query()->where('ip_address', $userIp)->whereNull('time')->exists())
            abort(403, __('your access has been limited.'));
    }


}
