<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classe;

class ClasseSeeder extends Seeder
{
    public function run()
    {
        $classes = [
            'Terminale A',
            'Première B',
            'Seconde C',
            'Terminale B',
            'Seconde A',
        ];

        foreach ($classes as $class) {
            Classe::updateOrCreate(['name' => $class]);
        }
    }
}
