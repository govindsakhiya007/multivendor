<?php

namespace App\Http\Requests\Orders;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends FormRequest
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
            'customer_id' => [
                'required',
                'exists:users,id'
            ],
            'vendor_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'vendor')
            ],
            'agent_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'agent')
            ],
            'amount' => [
                'required',
                'numeric',
                'min:1'
            ]
        ];
    }
}
