<?php

namespace Modules\Main\Http\Controllers\Web\Client\Search;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Http\Controllers\Services\SearchService;

class SearchController extends Controller
{
    public function __construct(public SearchService $service)
    {
    }

    public function index()
    {
        $result= $this->service->searchModels();
        $data=($result->data);
        return view('pages.main.search' , compact('data'));
    }


}
