<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numeroCompte' => $this->numero_compte,
            'titulaire' => $this->titulaire,
            'type' => $this->type,
            'solde' => $this->solde,
            'devise' => $this->devise,
            'dateCreation' => $this->date_creation ? $this->date_creation->toIso8601String() : null,
            'statut' => $this->statut,
            'motifBlocage' => $this->motif_blocage,
            'metadata' => [
                'derniereModification' => $this->derniere_modification ? $this->derniere_modification->toIso8601String() : null,
                'version' => $this->version,
            ],
            'client' => [ // Including client details in the resource
                'id' => $this->client_id,
                'email' => $this->email,
                'telephone' => $this->telephone,
                'adresse' => $this->adresse,
            ],
            'links' => [
                [
                    'rel' => 'self',
                    'href' => route('accounts.show', ['account' => $this->id]),
                    'method' => 'GET',
                ],
                [
                    'rel' => 'update',
                    'href' => route('accounts.update', ['account' => $this->id]),
                    'method' => 'PUT/PATCH',
                ],
                [
                    'rel' => 'delete',
                    'href' => route('accounts.destroy', ['account' => $this->id]),
                    'method' => 'DELETE',
                ],
            ],
        ];
    }
}
