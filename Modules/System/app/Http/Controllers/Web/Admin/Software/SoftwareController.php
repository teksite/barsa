<?php

namespace Modules\System\Http\Controllers\Web\Admin\Software;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\System\Http\Logics\SoftwareLogic;
use Modules\System\Http\Requests\Admin\SoftwareRequest;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

class SoftwareController extends Controller implements HasMiddleware
{
    public function __construct(public SoftwareLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:software-read'),
            new Middleware('can:software-edit', except: ['index']),
        ];
    }
    public function index(Solution $solution)
    {
        $results = $this->logic->getAllSoftware($solution);
        $softwares = $results->data;

        $trash = $this->logic->trashesCount();
        $trashCount = $trash->data;

        return view('system::pages.admin.software.index', compact('softwares','solution','trashCount'));
    }


    public function create(Solution $solution)
    {
        return view('system::pages.admin.software.create',compact('solution'));
    }


    public function store(SoftwareRequest $request ,Solution $solution)
    {
        $result = $this->logic->registerSoftware($request->validated() ,$solution);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.software.edit')->params([$solution ,$result->data])->go();

    }


    public function show(Solution $solution  , Software $software)
    {
        return redirect($software->path());
    }


    public function edit(Solution $solution , Software $software)
    {
        return view('system::pages.admin.software.edit', compact('solution' ,'software'));
    }


    public function update(SoftwareRequest $request, Solution $solution ,Software $software)
    {
        $result = $this->logic->changeSoftware($request->validated(), $software);
        return WebResponse::byResult($result, 'admin.solutions.software.edit')->params([$solution ,$software])->go();
    }


    public function destroy(Solution $solution ,Software $software)
    {
        $result = $this->logic->destroySoftware($software);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.software.index')->params($solution)->go();
    }
}
