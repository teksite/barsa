<?php

namespace Modules\SocialAuthentication\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthnticationTypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'type'=>'required|in:google,linkedin,github,gitlab,facebook,twitter',
            'client_id'=>'nullable|string',
            'client_secret_key'=>'nullable|string',
            'stance'=>'required|in:on,off'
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
