<?php
namespace App\Http\Requests;

use App\Models\Pizza;
use App\Models\Category;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\File;
use Illuminate\Foundation\Http\FormRequest;

class PizzaUpdateRequest extends FormRequest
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
            'original_name' => [
                'required',
                'max:255',
                Rule::exists(Pizza::class, 'name'),
            ],
            'name'          => [
                'required',
                'max:255',
                Rule::unique(Pizza::class),
            ],
            'description'   => [
                'required',
            ],
            'small_p'       => [
                'required',
                'numeric',
            ],
            'medium_p'      => [
                'required',
                'numeric',
            ],
            'large_p'       => [
                'required',
                'numeric',
            ],
            'category'      => [
                'required',
                Rule::exists(Category::class),
            ],
            'image'         => [
                'required',
                File::image(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Pizza name is required',
            'name.unique'          => 'Pizza name must be unique',
            'name.max'             => 'Pizza name must be less than 255 characters',
            'description.required' => 'Description is required',
            'small_p.required'     => 'Small pizza price is required',
            'small_p.decimal'      => 'Small pizza price must be a decimal number',
            'medium_p.required'    => 'Medium pizza price is required',
            'medium_p.decimal'     => 'Medium pizza price must be a decimal number',
            'large_p.required'     => 'Large pizza price is required',
            'large_p.decimal'      => 'Large pizza price must be a decimal number',
            'category.required'    => 'Category is required',
            'category.exists'      => 'Category does not exist',
            'image.required'       => 'Image is required',
            'image.image'          => 'Image must be an image',
        ];
    }
}