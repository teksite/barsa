<?php

namespace Lareon\Modules\Skill\App\Http\Controllers\Web\Admin\Skills;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Route;
use Lareon\Modules\Skill\App\Http\Controllers\Controller;
use Lareon\Modules\Skill\App\Http\Requests\Admin\NewSkillRequest;
use Lareon\Modules\Skill\App\Http\Requests\Admin\UpdateSkillRequest;
use Lareon\Modules\Skill\App\Logic\SkillLogic;
use Lareon\Modules\Skill\App\Models\Skill;
use Teksite\Lareon\Facade\WebResponse;

class SkillsController extends Controller implements HasMiddleware
{

    public function __construct(public SkillLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.skill.read'),
            new Middleware('can:admin.skill.create', only: ['create', 'store']),
            new Middleware('can:admin.skill.edit', only: ['edit', 'update']),
            new Middleware('can:admin.skill.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $res=$this->logic->get();
        $skills=$res->result;
        return view('skill::admin.pages.skills.index', compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('skill::admin.pages.skills.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewSkillRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.skills.index'))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill)
    {
        if(Route::has('skills.show')){
            return redirect()->route('skills.show', compact('skill'));
        }
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        return view('skill::admin.pages.skills.edit', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        $res = $this->logic->change($request->validated() , $skill);
        return WebResponse::byResult($res, route('admin.skills.edit', $skill))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        $res = $this->logic->delete($skill);
        return WebResponse::byResult($res, route('admin.skills.index'))->go();
    }
}
