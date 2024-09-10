<?php

namespace Modules\Captcha\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Captcha\Action\Facade\Captcha;
use Modules\Main\Models\Setting;

class RecaptchaRule implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        $local = Setting::query()->firstWhere('key', "captcha_local");
        $local_stance = $local ? $local->stance : 'off';

        $google = Setting::query()->firstWhere('key', "captcha_google_v2");
        $google_stance = $google ? $google->stance : 'off';

            if ($local_stance =='on') $this->validatingViaLocalRule($value , $fail);
            if ($google_stance == 'on') $this->validatingViaGoogleRule($value , $fail , $google);
    }

    private function validatingViaGoogleRule($value, $fail ,$google)
    {
        try {
            $data = collect(json_decode($google->value))->toArray();

            $siteSecret = $data['secret_key'];

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $data['secret_key'],
                'response' => $value,
                'remoteip' => request()->ip(),
            ])->json();
            $response['success'] ?: $fail('google validation fails');

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            $fail('something goes wrong in validating google recaptcha');
        }
    }


    private function validatingViaLocalRule($value, $fail)
    {
        if(!Captcha::check($value)) $fail(__('recaptcha validation fails, please try again'));


    }
}
