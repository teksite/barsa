<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Filemanager;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FileManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('main::pages.admin.filemanager.index');
    }


}
