<?php

namespace Lareon\Modules\Fence\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Lareon\Modules\Fence\App\Models\RestrictIp;
use Symfony\Component\HttpFoundation\Response;

class FenceMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {

        $type = $this->fenceType();
        $ip = $request->ip();
        if ($this->isDatabaseStorage()) {
            $isExist = $this->searchInDatabase($ip, $type);
        } else {
            $isExist = $this->searchInFile($ip, $type);
        }
        if ($type === 'white' && $isExist) {
            return $next($request);
        }
        if ($type === 'black' && !$isExist) {
            return $next($request);
        }
        abort(403, 'your ip is limited,');
    }

    private function isDatabaseStorage(): bool
    {
        return config('lareon.fence.storage', 'file') === 'database';
    }

    private function fenceType(): string
    {
        return config('lareon.fence.type', 'black');
    }

    private function searchInDatabase(string $ip, string $type = 'black'): bool
    {
        return RestrictIp::query()->where('ip_address', $ip)->where('type', $type)->exists();
    }

    private function searchInFile(string $ip, string $type = 'black'): bool
    {
        $filePath = storage_path('app/private/ip_address.php');
        if (File::exists($filePath)) {
            $ips = require $filePath;
            return in_array($ip, $ips[$type]);
        }else{
            return false;
        }

    }
}
