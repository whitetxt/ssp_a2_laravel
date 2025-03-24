<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('create-user');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => [
                'required',
                'string',
                'max:255',
            ],
            'email'    => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'isAdmin'  => [
                'boolean',
            ],
            'tempPass' => [
                'required',
                'string',
                'min:8',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'The name field is required.',
            'name.string'       => 'The name must be a string.',
            'name.max'          => 'The name may not be greater than 255 characters.',
            'email.required'    => 'The email field is required.',
            'email.string'      => 'The email must be a string.',
            'email.lowercase'   => 'The email must be in lowercase.',
            'email.email'       => 'The email must be a valid email address.',
            'email.max'         => 'The email may not be greater than 255 characters.',
            'email.unique'      => 'The email has already been taken.',
            'tempPass.required' => 'The password is required.',
            'tempPass.min'      => 'The password must be at least 8 characters.',
            'tempPass.max'      => 'The password must be less than 255 characters.',
        ];
    }
}
