<?php

namespace Modules\Comment\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentsRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'message'=>'required|min:5'
        ];
    }


    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('comment-edit') ;
    }
}
