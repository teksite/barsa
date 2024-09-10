<?php

namespace Modules\Main\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Captcha\Rules\RecaptchaRule;
use Modules\Main\Models\Setting;

class AuthRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'email' => 'required|string',
            'password' => 'required|string',
        ];
        if ($this->isCaptchaEnabled()) $rules = array_merge($rules, ['g-recaptcha-response' => ['required', new RecaptchaRule]]);

        return $rules;
    }

    public function authorize(): bool
    {
        return true;
    }

    private function isCaptchaEnabled(): bool
    {
        $g2 = Setting::query()->firstWhere('key', "captcha_google_v2");
        $g2_stance = $g2->stance == 'on';

        $local = Setting::query()->firstWhere('key', "captcha_local");
        $local_stance = $local->stance == 'on';

        return $g2_stance || $local_stance;
    }

}
