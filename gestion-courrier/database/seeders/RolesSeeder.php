<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    /**
     * Crée un utilisateur de test pour chaque rôle.
     * Lance avec : php artisan db:seed --class=RolesSeeder
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Chef Service Test',
                'email'    => 'chef.service@impots.ma',
                'password' => Hash::make('password'),
                'role'     => 'chef_service',
                'unite'    => 'Service Principal',
            ],
            [
                'name'     => 'Chef Subdivision Test',
                'email'    => 'chef.subdivision@impots.ma',
                'password' => Hash::make('password'),
                'role'     => 'chef_subdivision',
                'unite'    => 'Subdivision Gueliz',
            ],
            [
                'name'     => 'Chef Section Test',
                'email'    => 'chef.section@impots.ma',
                'password' => Hash::make('password'),
                'role'     => 'chef_section',
                'unite'    => 'Subdivision Gueliz',
            ],
            [
                'name'     => 'Gestionnaire Test',
                'email'    => 'gestionnaire@impots.ma',
                'password' => Hash::make('password'),
                'role'     => 'gestionnaire',
                'unite'    => 'Subdivision Gueliz',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }

        $this->command->info('✅ Utilisateurs de test créés :');
        $this->command->table(
            ['Email', 'Mot de passe', 'Rôle'],
            collect($users)->map(fn($u) => [$u['email'], 'password', $u['role']])->toArray()
        );
    }
}