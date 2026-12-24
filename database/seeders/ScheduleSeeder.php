<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        $professors = User::where('role', 'prof')->get();
        $classes = Classe::all();

        // Vérifier si des professeurs et des classes existent
        if ($professors->isEmpty() || $classes->isEmpty()) {
            $this->command->error('Aucun professeur ou classe disponible. Veuillez en ajouter avant de lancer ce seeder.');
            return;
        }

        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'];
        $timeSlots = ['08:00', '09:00', '10:00', '11:00', '12:00'];

        foreach ($professors as $professor) {
            // Mélanger les classes pour éviter la répétition
            $shuffledClasses = $classes->shuffle();

            foreach ($days as $index => $day) {
                // Obtenir une classe différente pour chaque jour
                $class = $shuffledClasses[$index % $shuffledClasses->count()];

                // Créer ou mettre à jour un horaire pour chaque jour
                Schedule::updateOrCreate(
                    [
                        'user_id' => $professor->id,
                        'day' => $day,
                    ],
                    [
                        'classe_id' => $class->id,
                        'time' => $timeSlots[$index % count($timeSlots)],
                        'session' => "Session " . ($index + 1),
                        'subject' => "Matière de {$professor->name}",
                    ]
                );
                
            }
        }

        $this->command->info('Emploi du temps généré avec succès.');
    }
}
