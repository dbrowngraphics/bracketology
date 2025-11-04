<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TournamentRegistration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AssignDivisionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * php artisan db:seed --class=AssignDivisionsSeeder
     */
    public function run(): void
    {
        $registrations = TournamentRegistration::with('belt.beltGroup')->get();

        foreach ($registrations as $registration) {
            $registration->assignDivision();
        }

        $this->command->info('Divisions assigned for all tournament registrations.');
    }
}
