<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use App\Models\Report;
use Carbon\Carbon;

class ReportSeeder extends Seeder
{
    public function run()
    {
        // Récupérer tous les professeurs
        $professors = User::where('role', 'prof')->get();

        // Récupérer toutes les classes
        $classes = Classe::all();

        // Vérifier que les classes et les professeurs existent
        if ($professors->isEmpty() || $classes->isEmpty()) {
            $this->command->error('Aucun professeur ou classe disponible. Veuillez en ajouter avant de lancer ce seeder.');
            return;
        }

        $reportsGenerated = 0;

        foreach ($professors as $professor) {
            foreach ($classes as $class) {
                // Vérifier si le rapport existe déjà pour ce professeur et cette classe
                $reportExists = Report::where('user_id', $professor->id)
                    ->where('classe_id', $class->id)
                    ->exists();

                if (!$reportExists) {
                    Report::create([
                        'user_id' => $professor->id,
                        'classe_id' => $class->id,
                        'content' => "Rapport de {$professor->name} pour la classe {$class->name}",
                        'cahier_de_text' => "Cahier de texte pour la classe {$class->name} par {$professor->name}",
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'), // Ajouter la date actuelle
                    ]);

                    $reportsGenerated++;
                }
            }
        }

        $this->command->info("{$reportsGenerated} rapports et cahiers de texte générés avec succès sans répétitions.");
    }
}
