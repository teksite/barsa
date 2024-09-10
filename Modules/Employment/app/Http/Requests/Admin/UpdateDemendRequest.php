<?php

namespace Modules\Employment\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Employment\Enums\DemandResult;

class UpdateDemendRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'note'=>'nullable|string',
            'result'=>['required' , Rule::in(DemandResult::cases())],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('job-demand-edit');
    }
}
