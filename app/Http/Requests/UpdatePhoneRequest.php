<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhoneRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone_brand' => 'sometimes|required|string|max:100',
            'phone_model' => 'sometimes|required|string|max:100',
            'phone_price' => 'sometimes|required|numeric|min:0',
            'phone_display_size' => 'sometimes|required|integer|min:1',
            'phone_is_smartphone' => 'sometimes|required|boolean',
            'barcode' => 'sometimes|required|string|max:255',
            'fk_category_phone' => 'sometimes|required|exists:categories,id'
        ];
    }
}
