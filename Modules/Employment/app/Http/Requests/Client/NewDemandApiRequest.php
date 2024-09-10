<?php

namespace Modules\Employment\Http\Requests\Client;

use Modules\Main\Http\Requests\ApiRequest;

class NewDemandApiRequest extends ApiRequest
{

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

    public function authorize(): bool
    {
        return true;
    }
}
