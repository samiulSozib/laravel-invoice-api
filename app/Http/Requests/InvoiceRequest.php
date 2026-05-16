<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
            //
            'customer_id' => 'required|exists:customers,id',
            'shop_id' => 'required|exists:shops,id',
            'tax' => 'required|numeric',
            'discount' => 'required|numeric',
            'sub_total' => 'required|numeric',
            'due' => 'required|numeric',
            'total' => 'required|numeric',
            'items' => 'required|array',
            'status' => 'required|boolean',
            'date' => 'required|date',
            'shipping_cost' => 'required|numeric',
            'payable_date' => 'required|date',
        ];
    }
}
