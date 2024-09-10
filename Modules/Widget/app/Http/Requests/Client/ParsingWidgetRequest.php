<?php

namespace Modules\Widget\Http\Requests\Client;

use Modules\Main\Http\Requests\ApiRequest;

class ParsingWidgetRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'attributes'=>'required|array',
            'attributes.label'=>'required|string',
            'innerContent'=>'nullable',
            'attributes.*'=>'nullable|string',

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
