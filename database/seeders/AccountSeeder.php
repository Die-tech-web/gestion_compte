<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;
use Illuminate\Support\Str;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Account::create([
            'first_name' => 'Madié',
            'last_name' => 'Niang',
            'email' => 'madie.niang@example.com',
            'phone_number' => '+221771234567',
            'address' => 'Dakar, Sénégal',
            'account_type' => 'Chèque',
            'balance' => 10000.00,
            'account_number' => 'ACC' . Str::upper(Str::random(7)),
            'status' => 'Actif',
        ]);

        Account::create([
            'first_name' => 'Fatou',
            'last_name' => 'Diop',
            'email' => 'fatou.diop@example.com',
            'phone_number' => '+221779876543',
            'address' => 'Thiès, Sénégal',
            'account_type' => 'Épargne',
            'balance' => 50000.00,
            'account_number' => 'ACC' . Str::upper(Str::random(7)),
            'status' => 'Actif',
        ]);

        Account::create([
            'first_name' => 'Alioune',
            'last_name' => 'Sow',
            'email' => 'alioune.sow@example.com',
            'phone_number' => '+221701122334',
            'address' => 'Saint-Louis, Sénégal',
            'account_type' => 'Chèque',
            'balance' => 2500.00,
            'account_number' => 'ACC' . Str::upper(Str::random(7)),
            'status' => 'Bloqué',
        ]);
    }
}
