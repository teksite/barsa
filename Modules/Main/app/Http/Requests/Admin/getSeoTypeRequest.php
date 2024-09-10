<?php

namespace Modules\Main\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Modules\Main\Http\Requests\ApiRequest;

class getSeoTypeRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            'seoType' => ['string', Rule::in(collect(config('seoschema.pageType'))->keys()->toArray())],
            'instance' => ['nullable'],
            'id' => ['nullable'],
        ];
    }

    public function authorize(): bool
    {
        return auth()->check();
    }
}
