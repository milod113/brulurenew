<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hemodynamic;
use Carbon\Carbon;

class HemodynamicSeeder extends Seeder
{
    public function run()
    {
        $date = Carbon::now()->format('Y-m-d'); // Set to today's date

        for ($i = 0; $i < 50; $i++) {
            Hemodynamic::create([
                'hospitalisation_id' => 12, // Use a valid hospitalisation_id
                'heart_rate' => rand(60, 100),
                'blood_pressure_systolic' => rand(90, 140),
                'blood_pressure_diastolic' => rand(60, 90),
                'hematocrit' => mt_rand(30, 50) / 100,
                'hemoglobin' => mt_rand(12, 18) / 100,
                'lactate' => mt_rand(1, 3) / 10,
                'urine_output' => rand(30, 100),
                'fluid_intake' => rand(500, 1500),
                'pvc' => mt_rand(5, 15),
                'temperature' => mt_rand(36, 38) + (mt_rand(0, 99) / 100),
                'notes' => 'Sample note for record ' . ($i + 1),
                'date' => $date,
                'time' => Carbon::createFromTime(rand(0, 23), rand(0, 59))->format('H:i'), // Random time
            ]);
        }
    }
}
