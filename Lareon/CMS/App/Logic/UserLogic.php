<?php

namespace Lareon\CMS\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Lareon\CMS\App\Events\UserRegistrationEvent;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Skill\App\Models\Skill;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class UserLogic
{
    /**
     * @param mixed $fetchData
     * @return ServiceResult
     */
    public function get(mixed $fetchData = []): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(User::class, ['name', 'phone', 'email'], ...$fetchData);
        });
    }

    /**
     * @param array $input
     * @return ServiceResult
     */
    public function register(array $input): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($input) {
            $input['slug'] = strtolower(Str::random(6) . time());
            $input['parent_id'] = auth()->id();
            $user = User::query()->create(Arr::except($input, ['sendNotification']));
            $user->assignRole('user');
            return $user;
        } ,successStatus: 201);
    }

    /**
     * @param array $input
     * @param User $user
     * @return ServiceResult
     */
    public function change(array $input, User $user): ServiceResult
    {
        return app(ServiceWrapper::class )(function () use ($input, $user) {
            if (!isset($input['password']) || $input['password'] == null) unset($input['password']);
            $user->update(Arr::except($input, ['roles', 'permissions', 'meta']));

            if (isset($input['email_verified'])) $user->markEmailAsVerified();
            if (isset($input['phone_verified'])) $user->markPhoneAsVerified();
//                $user->skills()?->sync($input['skills'] ?? []);

            if(request()->routeIs('admin.*') && auth()->id() != $user->id){
                $user->assignRole($input['roles'] ?? $user->roles()->pluck('id')->toArray());
                $user->syncPermissions($input['permissions'] ?? []);
            }
//            $user->saveSeo($input['seo'] ?? []);

            return $user;
        });
    }

    /**
     * @param User $user
     * @return ServiceResult
     */
    public function delete(User $user): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($user) {
//            $user->deactiveSeo();

            $user->delete();
        });
    }

    /**
     * @param string $word
     * @param array $columns
     * @return ServiceResult
     */
    public function find(string $word, array $columns = ['name']): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($columns, $word) {
            $users = User::query();
            $i = 1;
            foreach ($columns as $column) {
                $users = $i === 1 ? $users->where($column, 'LIKE',`%$word%`) : $users->orWhere($column, 'LIKE',`%$word%`);
                $i++;
            }
            return $users->select(['id','name','email'])->get();
        });
    }

    public function changePassword(User $user,array $input)
    {
        return app(ServiceWrapper::class)(function () use ($input, $user){
            $user->update(Arr::only($input, ['password']));
            return $user;
        });
    }

}

