<?php
namespace Lareon\Modules\System\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\System\App\Models\SoftwareGroup;

class UpdateGroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.software.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge( SoftwareGroup::rulesForModel(),[
        'title'=>['required','string','max:200' ,Rule::unique('system_software_groups','title')->ignore($this->group->id)],

        ]);
    }
}
