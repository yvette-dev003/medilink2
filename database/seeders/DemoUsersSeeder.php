<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Patient Demo', 'patient@medilink.test', 'patient'],
            ['Agent Accueil', 'accueil@medilink.test', 'agent_accueil'],
            ['Agent Caisse', 'caisse@medilink.test', 'agent_caisse'],
            ['Personnel Soignant', 'soignant@medilink.test', 'soignant'],
            ['Pharmacien Hospitalier', 'pharmacie@medilink.test', 'pharmacien_hospitalier'],
            ['Pharmacie Partenaire', 'partenaire@medilink.test', 'pharmacie_partenaire'],
            ['Chef de Service', 'chef@medilink.test', 'chef_service'],
            ['Administrateur Général', 'admin@medilink.test', 'admin_general'],
        ];

        foreach ($users as [$name, $email, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('Medilink123!'),
                ]
            );

            $user->syncRoles([$role]);
        }
    }
}