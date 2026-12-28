<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'title' => 'sometimes|required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'sometimes|required|string|max:150',
        'price' => 'sometimes|required|numeric|min:0|max:9999999999999.99',
        'currency' => 'sometimes|required|string|size:3',
        'bedrooms' => 'sometimes|required|integer|min:0',
        'bathrooms' => 'sometimes|required|integer|min:0',
        'area_sqft' => 'nullable|numeric|min:0|max:99999999.99',
        'property_type' => 'sometimes|required|string|max:50',
        'status' => 'sometimes|required|in:available,sold,rented'
        ];
    }
}
