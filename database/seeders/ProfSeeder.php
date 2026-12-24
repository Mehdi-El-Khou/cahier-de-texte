<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\Schedule;
use App\Models\Report;

class ProfSeeder extends Seeder
{
    public function run()
    {
        // Ajouter un professeur
        $user = User::create([
            'name' => 'Professeur Exemple',
            'email' => 'prof@example.com',
            'password' => bcrypt('password'),
            'role' => 'prof',
        ]);

        // Ajouter une classe
        $classe = Classe::create(['name' => 'Terminale A']);

        // Associer la classe au professeur
        $user->classes()->attach($classe->id);

        // Ajouter un emploi du temps
        Schedule::create([
            'user_id' => $user->id,
            'day' => 'Lundi',
            'session' => 'Matin',
            'subject' => 'Mathématiques',
        ]);

        // Ajouter un rapport
        Report::create([
            'user_id' => $user->id,
            'classe_id' => $classe->id,
            'content' => 'Excellent progrès dans la classe.',
        ]);
    }
}

