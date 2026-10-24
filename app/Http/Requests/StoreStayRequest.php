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
            'customer.email' => 'required|email|unique:customers,email',
            'customer.firstname' => 'required|string|max:255',
            'customer.lastname' => 'required|string|max:255',
            
            'stay.room_number' => 'required|integer',
            'stay.start_date' => 'required|date|after_or_equal:today',
            'stay.end_date' => 'required|date|after:stay.start_date',
            'stay.price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'customer.email.required' => "L'email du client est requis.",
            'customer.email.email' => "L'email du client doit être une adresse email valide.",
            'customer.email.unique' => "L'email du client est déjà utilisé.",
            'customer.firstname.required' => 'Le prénom du client est requis.',
            'customer.lastname.required' => 'Le nom du client est requis.',

            'stay.room_number.required' => 'Le numéro de chambre est requis.',
            'stay.room_number.integer' => 'Le numéro de chambre doit être un nombre.',
            'stay.start_date.required' => 'La date de début est requise.',
            'stay.start_date.after_or_equal' => 'La date de début doit être aujourd\'hui ou une date future.',
            'stay.end_date.required' => 'La date de fin est requise.',
            'stay.end_date.after' => 'La date de fin doit être après la date de début.',
            'stay.price.required' => 'Le prix est requis.',
            'stay.price.numeric' => 'Le prix doit être un nombre.',
            'stay.price.min' => 'Le prix doit être supérieur ou égal à 0.',
        ];
    }
}
