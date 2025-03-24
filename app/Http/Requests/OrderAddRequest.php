<?php

namespace App\Http\Requests;

use App\Models\Pizza;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class OrderAddRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pizza_id' => ['required', 'integer', Rule::exists(Pizza::class, 'id')],
            'quantity' => ['required', 'integer'],
            'size'     => ['required', 'string', Rule::in(['small', 'medium', 'large'])],
        ];
    }
}
