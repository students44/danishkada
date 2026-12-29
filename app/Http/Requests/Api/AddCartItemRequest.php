<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AddCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'options' => ['sometimes', 'array'],
            'options.*' => ['integer'],
            'addons' => ['sometimes', 'array'],
            'addons.*' => ['integer'],
            'special_instructions' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
