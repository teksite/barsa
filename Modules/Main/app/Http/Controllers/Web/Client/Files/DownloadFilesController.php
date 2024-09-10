<?php

namespace Modules\Main\Http\Controllers\Web\Client\Files;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;

class DownloadFilesController extends Controller
{
    public function downloads($filename)
    {
        if($filename == 'systemsaz'){
            $isExpired = URL::hasValidSignature(request());
            if($isExpired){
                $path = storage_path('app/downloads/trail-systemsaz.zip');
                return response()->download($path); // Redirect the user to the temporary URL for download
            }
        }
        abort(419);
    }
}
