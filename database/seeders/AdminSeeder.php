<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@vault.com'], // Перевірка, щоб не створювати дублікатів
            [
                'name' => 'Адміністратор системи',
                'password' => Hash::make('admin12345'),
                'role' => 'admin', // Або 'is_admin' => true залежно від твоєї бази
            ]
        );
    }
}