<?php

namespace Modules\Comment\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewCommentRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'message' => 'required|string',
            'model_type' => 'required|string',
            'model_id' => 'required|string',
            'parent_id' => 'required|string',
            'confirmed' => 'required|in:0,1',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('comment-create');
    }
}
