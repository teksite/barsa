<?php

namespace Modules\Form\Http\Requests\Client;
use Modules\Captcha\Rules\RecaptchaRule;
use Modules\Main\Http\Requests\ApiRequest;

class NewFormRegistrationApiRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            'form_id'=>'required|integer|exists:forms,id',
            'phone' => 'nullable|required',
            'email' => 'nullable|email',
            'company' => 'nullable|string',
            'name' => 'nullable|string',
            'url' => 'nullable|string',
            "formpot"=>'prohibited',
            'g-recaptcha-response'=>['required' , new RecaptchaRule],

            'activities' => 'nullable|string',
            'software' => 'nullable|array',
            'solutions.*' => 'required|exists:solutions,title',

            'department' => 'nullable|string',
            'message' => 'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
