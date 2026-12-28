<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StorePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

        
    public function messages():array
    {
       return[
                'title.required' => 'Please provide the property title.',
        'price.required' => 'Please provide the property listing price.',
        'price.min' => 'The property price cannot be negative.',
        'location.required' => 'Please specify the property location.',
        'status.in' => 'Property status must be available, sold or rented.'
       ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    
    public function rules(): array
    {
        return [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'required|string|max:150',
        'price' => 'required|numeric|min:0|max:9999999999999.99',
        'currency' => 'sometimes|required|string|size:3',
        'bedrooms' => 'sometimes|required|integer|min:0',
        'bathrooms' => 'sometimes|required|integer|min:0',
        'area_sqft' => 'nullable|numeric|min:0|max:99999999.99',
        'property_type' => 'required|string|max:50',
        'status' => 'sometimes|required|in:available,sold,rented'
        ];
    }


}
