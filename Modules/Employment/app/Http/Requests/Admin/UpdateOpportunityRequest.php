<?php

namespace Modules\Employment\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class UpdateOpportunityRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required','string',Rule::unique('occupation_opportunities','title')->ignore($this->opportunity->id)],
            'body' => 'nullable|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|nullable',
            'advantages' =>  'nullable|array',
            'advantages.*' => 'string|nullable',
            'featured_image' => 'string|nullable',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('job-opportunity-edit');
    }
}
