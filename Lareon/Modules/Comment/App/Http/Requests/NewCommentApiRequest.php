<?php

namespace Lareon\Modules\Comment\App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Lareon\CMS\App\Traits\DetectMaliciousPayload;
use Lareon\Modules\Comment\App\Models\Comment;
use Lareon\Modules\Comment\App\Rules\CheckParentCommentRule;
use Teksite\Extralaravel\Http\ApiFormRequest;

class NewCommentApiRequest extends ApiFormRequest
{
    use DetectMaliciousPayload;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (!$this->ajax()) return false;
        if (config('lareon.comment.allow') === 'auth') {
            return auth()->check() && auth()->user()->can('client.comment.create');
        } elseif (config('lareon.comment.allow') === 'any') {
            return true;
        }
        return false;
    }

    public function prepareForValidation(): void
    {
        try {
            $this->merge([
                'data_info' => [
                    'type' => decrypt($this->input('data_info.type')),
                    'identify' => decrypt($this->input('data_info.identify')),
                ],
            ]);
        } catch (DecryptException $e) {
            abort(403, 'invalid payload.');
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $preRules = Comment::rulesForModels();

        $authRules = config('lareon.comment.allow') === 'any' ? [
            'name' => 'required|string',
            'email' => 'required|string|email',
        ] : [];
        $modelRule = [
            'data_info' => 'required|array',
            'data_info.identify' => ['required', Rule::exists((new ($this->input('data_info.type')))->getTable(), 'id')],
            'data_info.type' => 'required|string',
            'parent' => ['nullable', 'numeric', new CheckParentCommentRule()],
        ];
        return array_merge($preRules, $authRules, $modelRule);
    }

    protected function moreRules(Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty()) return;
        $validated = $validator->validated();
        $type = $validated['data_info']['type'];
        $id = $validated['data_info']['identify'];
        $allowed = config('lareon.comment.classes', []);
        if (!in_array($type, $allowed)) {
            $this->validator->errors()->add('process', 'something go wrong with your data');
            return;
        }
        if (!(new $type)->whereId($id)->exists()) {
            $this->validator->errors()->add('process', 'something go wrong with your data!');
            return;
        }
    }


}
