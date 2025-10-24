<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Web\Cleint\DownlLoads;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;

class DownloadFileController extends Controller
{
    public function download(Request $request)
    {
        if (!URL::hasValidSignature($request)) abort(419);

        $validated = $request->validate([
            'url' => 'sometimes|string',
            'file' => 'sometimes|string'
        ]);
        if (isset($validated['url']) && $validated['url']) {
            return redirect()->to($validated['url']);
        }

        if (isset($validated['file']) && $validated['file']) {
            $path = storage_path('app/downloads/' . $validated['file']);
            return response()->download($path);
        }

        abort(404);

    }
}
