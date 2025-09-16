<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:250',
                Rule::unique('products', 'name')->ignore($this->product->id),
            ],
            'description' => [
                'nullable',
                'string',
                Rule::unique('products', 'description')->ignore($this->product->id),
            ],
            'price' => 'required|numeric|min:0',
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048',
                Rule::unique('products', 'image')->ignore($this->product->id),
            ],
            'category_id' => 'required|exists:categories,id'
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This product name already exists.',
            'description.unique' => 'This description is already used for another product.',
            'image.unique' => 'This image is already used for another product.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category is invalid.'
        ];
    }
}