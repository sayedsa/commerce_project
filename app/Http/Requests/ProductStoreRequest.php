<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
    //  */
    // public function authorize(): bool
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
     return [
            // Single main image
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Multiple images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            // Basic info
            'name' => 'required|string|min:3|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',

            // Pricing & stock
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',

            // Colors (array or comma separated)
            'colors' => 'nullable|array',
            'colors.*' => 'string|max:50',

            // Descriptions
            'short_description' => 'required|string|max:500',
            'description' => 'required|string|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Main product image is required.',
            'image.image' => 'The main image must be a valid image file.',
            'images.*.image' => 'Each additional image must be a valid image.',
            'sku.unique' => 'This SKU already exists.',
            'price.numeric' => 'Price must be a number.',
            'qty.integer' => 'Quantity must be an integer.',
        ];
    }
}
