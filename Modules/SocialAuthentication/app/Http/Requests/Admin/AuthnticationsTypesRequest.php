<?php

namespace Modules\SocialAuthentication\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AuthnticationsTypesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'type'=>'required|in:google,linkedin,github,gitlab,facebook,twitter'
        ];

    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('app-setting');
    }
}
