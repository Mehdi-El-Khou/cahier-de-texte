<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\CahierTexte;

class CahierTexteSeeder extends Seeder
{
    public function run()
    {
        // Récupérer tous les professeurs
        $professors = User::where('role', 'prof')->get();

        // Récupérer toutes les classes
        $classes = Classe::whereIn('id', [1, 2, 3, 4, 5])->get(); // Limiter aux 5 classes

        // Vérifier que les classes et les professeurs existent
        if ($professors->isEmpty() || $classes->isEmpty()) {
            $this->command->error('Aucun professeur ou classe disponible. Veuillez en ajouter avant de lancer ce seeder.');
            return;
        }

        foreach ($professors as $professor) {
            foreach ($classes as $class) {
                // Vérifier s'il n'existe pas déjà un cahier de texte pour ce professeur et cette classe
                $existingCahierTexte = CahierTexte::where('user_id', $professor->id)
                    ->where('classe_id', $class->id)
                    ->first();

                // Si un cahier de texte n'existe pas, en créer un
                if (!$existingCahierTexte) {
                    CahierTexte::create([
                        'user_id' => $professor->id,
                        'classe_id' => $class->id,
                        'date' => now()->toDateString(), // La date actuelle
                        'content' => "Contenu du cahier de texte de {$professor->name} pour la classe {$class->name}",
                    ]);
                }
            }
        }

        $this->command->info('Cahier de texte généré avec succès.');
    }
}

