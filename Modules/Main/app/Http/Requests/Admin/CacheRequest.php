<?php

namespace Modules\Main\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CacheRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'type'=>'required|in:cache,view,config,route,event,optimize,response'

        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('app-setting');
    }
}
