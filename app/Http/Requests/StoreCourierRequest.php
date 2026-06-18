<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to make this request for now
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'unique:couriers', 'regex:/^([0-9\s\-\+\(\)]*)$/'], // Basic phone regex
            'email' => ['required', 'string', 'email', 'max:255', 'unique:couriers'],
            'level' => ['required', 'integer', 'between:1,5'],
            'status' => ['boolean'], // Assuming status can be sent on creation
        ];
    }
}
