<?php
namespace Lareon\Modules\Questionnaire\App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Crypt;
use Lareon\CMS\App\Traits\DetectMaliciousPayload;
use Lareon\Modules\Captcha\App\Rules\CaptchaRule;
use Lareon\Modules\Questionnaire\App\Models\Form;
use Lareon\Modules\Questionnaire\App\Models\Inbox;
use Teksite\Extralaravel\Http\ApiFormRequest;

class NewRegistrationApiRequest extends ApiFormRequest
{
    use DetectMaliciousPayload;

    protected ?Form $form = null;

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
        $this->loadForm();
        $formRules = $this->form->validationRules->rules;

        return  array_merge(
            Inbox::rulesForModels(),
            $this->rulesOfTheForm($this->form->validationRules->rules ?? []),
            ['g-recaptcha-response' => new CaptchaRule()]
        );
    }

    protected function passedValidation(): void
    {
        $this->merge(['form' => $this->form]);
    }

    /**
     * Load and decrypt form identify value.
     */
    protected function loadForm(): void
    {
        $identify = $this->input('data_info.identify');

        if (!$identify)  abort(403, 'Suspicious behavior: missing form identifier.');


        try {
            $formId = Crypt::decrypt($identify);
            $this->form = Form::query()->where('active',1)->where('id',$formId)->firstOrFail();
        } catch (DecryptException $e) {
            abort(403, 'Invalid or tampered form identifier.');
        } catch (\Throwable $e) {
            abort(404, 'Form not found or no longer available.');
        }
    }

    /**
     * Convert dynamic rule array to associative validation rules.
     *
     * @param  array<int, array<string, mixed>>  $formRuleArray
     * @return array<string, ValidationRule|array|string>
     */
    protected function rulesOfTheForm(array $formRuleArray): array
    {
        return collect($formRuleArray)
            ->mapWithKeys(fn ($item) => [$item['field'] => $item['rules']])
            ->toArray();
    }
}
