<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Route;
use Lareon\CMS\App\Events\UserRegistrationEvent;
use Lareon\CMS\App\Http\Requests\Admin\NewUserRequest;
use Lareon\CMS\App\Http\Requests\Admin\UpdateUserRequest;
use Lareon\CMS\App\Logic\UserLogic;
use Lareon\CMS\App\Logic\UserMetaLogic;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Http\Requests\Admin\CourseUserRequest;
use Lareon\Modules\Academy\App\Logic\AuthorizeLogic;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Lareon\Facade\WebResponse;

class UsersController extends Controller implements HasMiddleware
{

    public function __construct(public AuthorizeLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.course.access.read'),
            new Middleware('can:admin.course.access.create', only: ['create', 'store']),
            new Middleware('can:admin.course.access.edit', only: ['edit', 'update']),
            new Middleware('can:admin.course.access.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=$this->logic->getUsers()->result;
        return view('academy::admin.pages.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('academy::admin.pages.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseUserRequest $request, User $user)
    {
        $res = $this->logic->chaneUserAccess($user , $request->validated());
        return WebResponse::byResult($res, route('admin.academy.users.edit', $user))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
     abort(404);
    }
}
