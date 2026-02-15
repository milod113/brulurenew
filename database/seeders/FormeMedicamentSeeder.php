<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FormeMedicamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $formes = [
            'Comprimé',
            'Gélule',
            'Sirop',
            'Pommade',
            'Solution injectable',
            'Suppositoire',
            'Patch',
            'Gouttes',
            'Poudre',
            'Aérosol',
            'Capsule',
            'Suspension',
            'Emulsion',
            'Crème',
            'Gel',
            'Pâte',
            'Granulés'
        ];

        foreach ($formes as $forme) {
            DB::table('formes_medicaments')->insert([
                'nom' => $forme,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
