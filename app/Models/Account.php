<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_compte',
        'titulaire',
        'type',
        'solde',
        'devise',
        'date_creation',
        'statut',
        'motif_blocage',
        'derniere_modification',
        'version',
        'client_id',
        'email',
        'telephone',
        'adresse',
    ];

    protected $casts = [
        'solde' => 'float',
        'date_creation' => 'datetime',
        'derniere_modification' => 'datetime',
        'version' => 'integer',
    ];
}
