<?php
namespace Lareon\Modules\Employment\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Lareon\Modules\Tag\App\Models\Tag;

class NewApplicationRequest extends FormRequest
{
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
        return [];
    }
}
