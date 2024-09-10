<?php

namespace Modules\Main\Http\Controllers\Services;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Role;

class UsersServices
{
    public function getAllUsers()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(User::class, ['name', 'email', 'phone']);
        });
    }

    public function registerUser(array $inputs ,bool $verified=false): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($verified, $inputs) {
            $inputs['username'] = 'user-' . strtolower(Str::random(1)) . time();
            $user = auth()->check() ? auth()->user()->children()->create($inputs) : User::query()->create($inputs);
            $uerRole = Role::query()->firstWhere('title', 'user');
            $user->roles()->attach($uerRole);
            $user->meta()->create([
                'key' => 'max_user_creation',
                'value' => 5,
                'stance' => 'off'
            ]);
            if($verified) $user->markEmailAsVerified();
            return $user;
        });
    }

    public function changeUser(array $inputs, User|Authenticatable $user)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $user) {

            if (!isset($inputs['password'])) $inputs = array_diff_key($inputs, ['password' => null]);

            $user->update($inputs);

            //if(isset($inputs['permissions']))  $user->permissions()->sync($inputs['permissions']);
            if (isset($inputs['roles'])) $user->roles()->sync($inputs['roles']);

            $user->meta()->updateOrCreate(
                ['key' => 'extra_info'],
                ['value' => json_encode($inputs['meta'])]
            );

            if (isset($inputs['max_user_creation'])) $user->meta()->updateOrCreate(['key' => 'max_user_creation'], ['value' => $inputs['max_user_creation'], 'stance' => 'on']);

            return $user;
        });
    }

    public function destroyUser(User $user)
    {
        return app(ServiceWrapper::class)(function () use ($user) {
            $user->delete();
        });
    }

    public function changePassword(array $inputs, User $user)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $user) {
            $user->forceFill(['password' => Hash::make($inputs['password'])]);
            Auth::logoutOtherDevices($inputs['password']);
            auth()->logout();
        });
    }

    public function terminateAllSession(array $inputs, User $user)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $user) {
          //  Auth::logoutOtherDevices($inputs['password']);
          //  Auth::logoutCurrentDevice();
            Auth::user()->tokens()->delete();

        });

    }

    public function fetchUsers($keyword)
    {
        $keyword=$keyword['title'];
        return app(ServiceWrapper::class)(function ()  {
            return app(FetchServiceData::class)(User::class, ['name', 'email', 'phone'] ,paginating:-1 ,only:['id' ,'name','phone','email']);
        });
    }
}
