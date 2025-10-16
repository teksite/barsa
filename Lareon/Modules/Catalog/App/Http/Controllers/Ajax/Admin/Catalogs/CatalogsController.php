<?php

namespace Lareon\Modules\Catalog\App\Http\Controllers\Ajax\Admin\Catalogs;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Lareon\Modules\Catalog\App\Http\Controllers\Controller;
use Lareon\Modules\Catalog\App\Logic\CatalogLogic;
use Lareon\Modules\Catalog\App\Models\Catalog;
use Teksite\Lareon\Facade\JsonResponse;

class CatalogsController extends Controller
{
    public function __construct(public CatalogLogic $logic)
    {
    }

    public function index(Request $request)
    {
        $validated=Validator::make($request->all() ,['title'=>'required|string'])->validate();
        $result = $this->logic->find($validated);
        return JsonResponse::response()->byResult($result)->reply();
    }
}
