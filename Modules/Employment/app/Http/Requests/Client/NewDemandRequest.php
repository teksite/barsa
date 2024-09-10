<?php

namespace Modules\Employment\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class NewDemandRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'opportunity'=>['required','exists:occupation_opportunities,id'],
            'name'=>['required','string','min:4'],
            'email'=>['required','email'],
            'phone'=>['required','regex:/^[0][9][0-9]{9,9}$/'],
            'file'=>['required','max:5120','mimes:pdf'],
            'jobTitle'=>['required','exists:occupation_opportunities,title'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
