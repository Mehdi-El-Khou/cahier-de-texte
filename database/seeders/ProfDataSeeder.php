<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\Schedule;
use App\Models\Report;
use App\Models\CahierTexte;

class ProfDataSeeder extends Seeder
{
    public function run()
    {
        // Créer un professeur
        $prof = User::updateOrCreate(
            ['email' => 'prof@example.com'], // Vérifie si l'email existe déjà
            [
                'name' => 'Professeur Exemple',
                'password' => bcrypt('password'),
                'role' => 'prof',
            ]
        );

        // Créer des classes
        $classes = [
            ['name' => 'Terminale A'],
            ['name' => 'Première B'],
            ['name' => 'Seconde C'],
        ];
        foreach ($classes as $class) {
            $classe = Classe::updateOrCreate($class);
            $prof->classes()->attach($classe->id); // Associe la classe au professeur
        }

        // Créer un emploi du temps
        $schedules = [
            ['day' => 'Lundi', 'session' => 'Matin', 'subject' => 'Mathématiques'],
            ['day' => 'Mardi', 'session' => 'Après-midi', 'subject' => 'Physique'],
            
        ];
        foreach ($schedules as $schedule) {
            $prof->schedules()->create($schedule);
        }

        // Créer des rapports
        $reports = [
            ['classe_id' => 1, 'content' => 'Bonne participation des élèves.'],
            ['classe_id' => 2, 'content' => 'Travail à améliorer.'],
        ];
        foreach ($reports as $report) {
            $prof->reports()->create($report);
        }

        // Créer des cahiers de texte
        $cahierTextes = [
            ['classe_id' => 1, 'content' => 'Chapitre 1 : Les fonctions.'],
            ['classe_id' => 2, 'content' => 'Chapitre 2 : Les équations différentielles.'],
        ];
        foreach ($cahierTextes as $cahierTexte) {
            $prof->cahierTextes()->create($cahierTexte);
        }
    }
}
