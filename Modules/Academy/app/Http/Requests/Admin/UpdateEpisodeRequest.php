<?php

namespace Modules\Academy\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Enums\PublishStatusEnum;

class UpdateEpisodeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'course_id' =>'required|exists:courses,id',
            'chapter_id' => 'required|exists:chapters,id',
            'order' => 'required|numeric|min:1',
            'title' => 'required|string',
            'slug' => ['required' ,'string',Rule::unique('episodes','slug')->ignore($this->episode->id)],
            'body' => 'nullable',
            'excerpt' => 'nullable',
            'featured_image' => 'nullable|string',
            'video' =>'nullable|string',
            'downloadable' =>'nullable|string',
            'file' => 'nullable|string',
            'relative_courses'=>'sometimes|array',
            'relative_courses.*'=>'exists:courses,id',
            'relative_episodes'=>'sometimes|array',
            'relative_episodes.*'=>'exists:episodes,id',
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
