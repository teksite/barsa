<?php

namespace Lareon\Modules\Employment\App\Http\Requests;

use Lareon\CMS\App\Traits\DetectMaliciousPayload;
use Lareon\Modules\Captcha\App\Rules\CaptchaRule;
use Teksite\Extralaravel\Http\ApiFormRequest;

class NewApplicationApiRequest extends ApiFormRequest
{
    use DetectMaliciousPayload;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->ajax();;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(
            ['g-recaptcha-response' => new CaptchaRule()],
            [
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:150',
                'phone' => 'required|string|max:15',
                'opportunity' => 'required|string|max:255|exists:vacancies,id',
                'file' => 'required|file|max:4000|mimes:pdf',

            ]);
    }
}
