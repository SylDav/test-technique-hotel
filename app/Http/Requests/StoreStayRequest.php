<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStayRequest extends FormRequest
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
            // 'customer_id' => 'required|exists:customers,id',
            'customer.firstname' => 'required|string|max:255',
            'customer.lastname' => 'required|string|max:255',
            'customer.email' => 'required|email|unique:customers,email',
            
            'stay.room_number' => 'required|string|max:10',
            'stay.start_date' => 'required|date|after_or_equal:today',
            'stay.end_date' => 'required|date|after:stay.start_date',
            'stay.price' => 'required|numeric|min:0',
        ];
    }
}
