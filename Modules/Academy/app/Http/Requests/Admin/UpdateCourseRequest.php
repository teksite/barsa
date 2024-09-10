<?php

namespace Modules\Academy\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Enums\PublishStatusEnum;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [

            'group_id' =>'required|exists:course_groups,id',
            'order' =>'required|numeric|min:0',
            'title' =>'required|string',
            'slug' => ['required', 'string', Rule::unique('courses','slug')->ignore($this->course->id)],
            'body' =>'nullable',
            'excerpt' =>'nullable',
            'featured_image' =>'nullable',
            'video' =>'nullable',
            'mentor' =>'nullable',
            'chapters' =>'required|array',
            'is_completed' => 'sometimes',
            'type'=>['required', Rule::in(array_column(CourseTypeEnum::cases(), 'value'))],
            'status'=>['required', Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],

            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'tags'=>'nullable|array',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('course-edit');
    }
}
