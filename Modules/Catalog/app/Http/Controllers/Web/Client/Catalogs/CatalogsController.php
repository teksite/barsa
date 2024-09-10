<?php

namespace Modules\Catalog\Http\Controllers\Web\Client\Catalogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CatalogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Catalog::index');
    }

    /**
     * restore one instance from trash
     */
    public function undo($id): RedirectResponse
    {
        //
    }

    /**
     * delete one instance from DB
     */
    public function prune($id): RedirectResponse
    {
      //;
    }

    /**
     *  restore all instances.
     */
    public function restore(): RedirectResponse
    {
       //
    }

    /**
     * delete all instances.
     */
    public function flush(): RedirectResponse
    {
        //
    }


}
