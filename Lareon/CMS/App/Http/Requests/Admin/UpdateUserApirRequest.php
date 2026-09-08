<?php
namespace Lareon\CMS\App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Teksite\Extralaravel\Http\ApiFormRequest;

class UpdateUserApirRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'token' => 'required|string',
            "phone" => ['sometimes','nullable','string', Rule::unique('users','phone')->ignore($this->user->id)],
            "password" => ['sometimes','nullable','string', "min:8"],
        ];
    }
}
