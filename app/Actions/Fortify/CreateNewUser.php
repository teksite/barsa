<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Http\Controllers\Services\UsersServices;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param array<string, string> $input
     * @throws ValidationException
     */
    public function create(array $input): User
    {

        $validated=Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class),],
            'phone' => ['required', 'numeric', Rule::unique(User::class),],
//            'username' => ['required', 'string', 'max:255', Rule::unique(User::class),],


            'password' => $this->passwordRules(),
        ]);
        $validated->validate();
        return (new UsersServices())->registerUser($validated->validated())->data;
    }
}
