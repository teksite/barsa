<?php
namespace Lareon\Modules\Certificate\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Certificate\App\Models\Certificate;

class UpdateCertificateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.certificate.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge( Certificate::rules() ,[
            'title'=>['required','string','min:3','max:200' ,Rule::unique('certificates' ,'title')->ignore($this->certificate->id)],

        ]);
    }
}
