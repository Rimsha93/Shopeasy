<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:250|unique:products,name',
            'description' => 'required|string|unique:products,description',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048|unique:products,image',
            'category_id' => 'required|exists:categories,id'
        ];
    }

    public function messages()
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