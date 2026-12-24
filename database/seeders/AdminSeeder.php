<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Ce seeder crée ou met à jour un administrateur avec les informations spécifiées.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'mehdiel@gmail.com'], // Condition de recherche pour éviter les doublons
            [
                'name' => 'Mehdi', // Nom de l'administrateur
                'email' => 'mehdiel@gmail.com', // Email de l'administrateur
                'password' => bcrypt('mehdi123456'), // Hash du mot de passe
                'role' => 'admin', // Rôle assigné à l'utilisateur
            ]
        );

        // Message pour indiquer que le seeder a été exécuté
        $this->command->info('Administrateur "Mehdi" ajouté ou mis à jour avec succès.');
    }
}
