<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $agentId = $this->route('agent');

        return [
            'first_name'   => ['nullable','string','max:100'],
            'last_name'    => ['nullable','string','max:100'],
            'email'        => ['required','email','max:190', Rule::unique('agents','email')->ignore($agentId)],
            'phone_number' => ['nullable','string','max:50'],
            'date_of_birth'=> ['nullable','date'],
            'age'          => ['nullable','integer','min:0','max:120'],
            'gender'       => ['nullable','in:male,female'],
            'password'     => ['nullable','string','min:6','max:100','confirmed'],
            'avatar'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'bio'          => ['nullable','string','max:5000'],
            'facebook'     => ['nullable','url'],
            'twitter'      => ['nullable','url'],
            'google'       => ['nullable','url'],
            'linkedin'     => ['nullable','url'],
            'active'       => ['nullable','boolean'],
        ];
    }
}
