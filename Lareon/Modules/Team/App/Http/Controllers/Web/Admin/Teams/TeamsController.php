<?php

namespace Lareon\Modules\Team\App\Http\Controllers\Web\Admin\Teams;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Team\App\Http\Controllers\Controller;
use Lareon\Modules\Team\App\Http\Requests\Admin\NewTeamRequest;
use Lareon\Modules\Team\App\Http\Requests\Admin\UpdateTeamRequest;
use Lareon\Modules\Team\App\Logic\TeamLogic;
use Lareon\Modules\Team\App\Models\Team;
use Teksite\Lareon\Facade\WebResponse;

class TeamsController extends Controller implements HasMiddleware
{
    public function __construct(public TeamLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.team.read'),
            new Middleware('can:admin.team.create', only: ['create', 'store']),
            new Middleware('can:admin.team.edit', only: ['edit', 'update']),
            new Middleware('can:admin.team.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = $this->logic->get()->result;

        return view('team::admin.pages.teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team::admin.pages.teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewTeamRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.teams.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
       abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('team::admin.pages.teams.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamRequest $request, Team $team)
    {
        $res = $this->logic->change($request->validated(), $team);
        return WebResponse::byResult($res, route('admin.teams.edit', $team))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        $res = $this->logic->delete($team);
        return WebResponse::byResult($res, route('admin.teams.index'))->go();
    }
}
