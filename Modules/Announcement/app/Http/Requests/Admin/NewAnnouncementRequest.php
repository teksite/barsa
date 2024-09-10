<?php

namespace Modules\Announcement\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewAnnouncementRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string',
            'message'=>'required|string',
            'pinned'=>'sometimes',
            'routes' =>'required|array',
            'routes.*'=>'required|in:site,email,sms,telegram',
            'users'=>'nullable|sometimes|array',
            'roles'=>'nullable|sometimes|array',

        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('announcement-create');
    }
}
