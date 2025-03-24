<?php

namespace App\Http\Requests;

use App\Models\Pizza;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Http\FormRequest;

class PizzaDeleteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('create-pizza');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                Rule::exists(Pizza::class, 'name'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Pizza name is required.',
            'name.exists'   => 'Pizza does not exist.',
        ];
    }
}
