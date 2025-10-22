<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountRequest extends FormRequest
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
            'type' => 'sometimes|string|in:epargne,cheque',
            'solde' => 'sometimes|numeric|min:0',
            'devise' => 'sometimes|string|max:10',
            'client.id' => 'sometimes|nullable|uuid',
            'client.titulaire' => 'sometimes|string|max:255',
            'client.email' => 'sometimes|string|email|max:255',
            'client.telephone' => ['sometimes', 'string', 'regex:/^\+?\d{9,15}$/'],
            'client.adresse' => 'sometimes|string|max:255',
            'statut' => 'sometimes|string|in:actif,bloque',
            'motifBlocage' => 'sometimes|nullable|string|max:255',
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
            'solde' => 'solde',
            'devise' => 'devise',
            'client.id' => 'ID du client',
            'client.titulaire' => 'titulaire du compte',
            'client.email' => 'e-mail du client',
            'client.telephone' => 'téléphone du client',
            'client.adresse' => 'adresse du client',
            'statut' => 'statut',
            'motifBlocage' => 'motif de blocage',
        ];
    }
}
