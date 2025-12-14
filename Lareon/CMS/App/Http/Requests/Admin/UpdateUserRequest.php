<?php

namespace Lareon\CMS\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\Skill\App\Models\Skill;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.user.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return collect(User::rules())->merge([
            'password' => 'nullable|string',
            'meta' => 'array',
            'email_verified' => 'sometimes',
            'phone_verified' => 'sometimes',

            'permissions' => 'array|sometimes',
            'permissions.*' => 'exists:auth_permissions,id',
        ])->when(auth()->user()->hasPermission('admin.user.edit'), function (Collection $data) {
            return $data->filter(fn($item, $key) => !in_array($key, ['email', 'phone']));
        })->when(auth()->user()->id != $this->user->id, function (Collection $data) {
            return $data->merge([
                'roles' => 'array|required',
                'roles.*' => 'exists:auth_roles,id',
            ]);
        })->toArray();
    }
}
