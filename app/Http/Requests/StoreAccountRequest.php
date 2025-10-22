<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest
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
            'type' => 'required|string|in:epargne,cheque',
            'solde' => 'required|numeric|min:0',
            'devise' => 'required|string|max:10',
            'client.id' => 'nullable|uuid', // Assuming client ID is a UUID if provided
            'client.titulaire' => 'required|string|max:255',
            'client.email' => 'required|string|email|max:255',
            'client.telephone' => ['required', 'string', 'regex:/^\+?\d{9,15}$/'], // More generic phone number regex
            'client.adresse' => 'required|string|max:255',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => 'type de compte',
            'solde' => 'solde initial',
            'devise' => 'devise',
            'client.id' => 'ID du client',
            'client.titulaire' => 'titulaire du compte',
            'client.email' => 'e-mail du client',
            'client.telephone' => 'téléphone du client',
            'client.adresse' => 'adresse du client',
        ];
    }
}
