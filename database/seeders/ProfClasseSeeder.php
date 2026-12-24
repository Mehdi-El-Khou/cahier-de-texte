<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;

class ProfClasseSeeder extends Seeder
{
    public function run()
    {
        $professors = User::where('role', 'prof')->get();
        $classes = Classe::all();

        foreach ($professors as $professor) {
            $professor->classes()->syncWithoutDetaching($classes->pluck('id')->toArray());
        }

        $this->command->info('Professeurs associés aux classes avec succès.');
    }
}
