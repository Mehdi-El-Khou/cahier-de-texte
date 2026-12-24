<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use Carbon\Carbon;

class UpdateReportSeeder extends Seeder
{
    public function run()
    {
        // Parcourir tous les rapports et modifier 'cahier_de_text' et 'updated_at'
        Report::all()->each(function ($report) {
            $report->update([
                'cahier_de_text' => "Contenu mis à jour pour la classe {$report->classe->name}",
                
                'updated_at' => Carbon::now(), // Met à jour la date à l'instant actuel
            ]);
        });

        $this->command->info("Les contenus des cahiers de texte et les dates ont été mis à jour avec succès.");
    }
}
