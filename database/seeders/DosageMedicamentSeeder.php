<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosageMedicamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosages = [
            ['dosage' => '1', 'unite' => 'mg'],
            ['dosage' => '2', 'unite' => 'mg'],
            ['dosage' => '5', 'unite' => 'mg'],
            ['dosage' => '10', 'unite' => 'mg'],
            ['dosage' => '25', 'unite' => 'mg'],
            ['dosage' => '50', 'unite' => 'mg'],
            ['dosage' => '100', 'unite' => 'mg'],
            ['dosage' => '250', 'unite' => 'mg'],
            ['dosage' => '500', 'unite' => 'mg'],
            ['dosage' => '1000', 'unite' => 'mg'],
            ['dosage' => '1', 'unite' => 'g'],
            ['dosage' => '5', 'unite' => 'ml'],
            ['dosage' => '10', 'unite' => 'ml'],
            ['dosage' => '50', 'unite' => 'ml'],
            ['dosage' => '100', 'unite' => 'ml'],
            ['dosage' => '500', 'unite' => 'ml'],
            ['dosage' => '1000', 'unite' => 'ml'],
            ['dosage' => '10', 'unite' => 'µg'],
            ['dosage' => '50', 'unite' => 'µg'],
            ['dosage' => '100', 'unite' => 'µg'],
            ['dosage' => '500', 'unite' => 'µg'],
            ['dosage' => '1000', 'unite' => 'µg'],
            ['dosage' => '100', 'unite' => 'UI'],
            ['dosage' => '1000', 'unite' => 'UI'],
            ['dosage' => '5000', 'unite' => 'UI'],
            ['dosage' => '10000', 'unite' => 'UI'],
            ['dosage' => '1', 'unite' => 'goutte'],
            ['dosage' => '10', 'unite' => 'gouttes'],
            ['dosage' => '1', 'unite' => 'comprimé'],
            ['dosage' => '1', 'unite' => 'gélule'],
            ['dosage' => '1', 'unite' => 'suppositoire'],
            ['dosage' => '1', 'unite' => 'ampoule'],
            ['dosage' => '1', 'unite' => 'sachet'],
            ['dosage' => '1', 'unite' => 'pulvérisation'],
        ];

        DB::table('dosages_medicaments')->insert($dosages);
    }
}
