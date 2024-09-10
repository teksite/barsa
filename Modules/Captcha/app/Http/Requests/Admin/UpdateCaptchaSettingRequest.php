<?php

namespace Modules\Captcha\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCaptchaSettingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'stance'=>'required|in:on,off',
            'type'=>'required|in:google_v2,local',
            'site_key'=>'nullable|string',
            'secret_key'=>'nullable|string',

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
