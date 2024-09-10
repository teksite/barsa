<?php

namespace Modules\RestrictIp\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewBlockedIpRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'time' => 'nullable|string',
            'ip_address' => 'required|string|ipv4|ip|unique:blocked_ips,ip_address',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('app-setting');
    }
}
