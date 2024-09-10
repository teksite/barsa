<?php

namespace Modules\RestrictIp\Http\Controllers\Web\Admin\Ips;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\RestrictIp\Http\Controllers\Services\RestrictIpsServices;
use Modules\RestrictIp\Http\Requests\Admin\NewBlockedIpRequest;
use Modules\RestrictIp\Models\BlockedIp;

class RestrictIpsController extends Controller implements HasMiddleware
{
    public function __construct(public RestrictIpsServices $restrictIpsServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:permission-read'),
        ];
    }

    public function index()
    {
        $results = $this->restrictIpsServices->getAllBlockedIps();
        $blockedIps=$results->data;
        return view('restrictip::pages.admin.blocked.index', compact('blockedIps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->action([RestrictIpsController::class , 'index']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewBlockedIpRequest $request): RedirectResponse
    {
        $result = $this->restrictIpsServices->registerBlockedIp($request->validated());
        return WebResponse::byResult($result, 'admin.blockedips.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function show(BlockedIp $blockedIp)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlockedIp $blockedIp)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlockedIp $blockedIp): RedirectResponse
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlockedIp $blockedip)
    {
        $result = $this->restrictIpsServices->destroyBlockedIp($blockedip);
        return WebResponse::redirect()->byResult($result, 'admin.blockedips.index')->go();
    }
}
