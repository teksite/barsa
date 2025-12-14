<?php
namespace Lareon\Modules\Employment\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lareon\CMS\App\Traits\DetectMaliciousPayload;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Lareon\Modules\Tag\App\Models\Tag;

class NewApplicationRequest extends FormRequest
{
    use DetectMaliciousPayload;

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
            'name'=>'required|string|max:100',
            'email'=>'required|email|max:150',
            'phone'=>'required|string|max:15',
            'opportunity'=>'required|string|max:255|exists:vacancies,id',
            'file'=>'required|max:4000|mimes:pdf',
        ];
    }
}
