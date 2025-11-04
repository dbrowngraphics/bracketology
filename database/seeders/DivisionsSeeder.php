<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\BeltGroup;
use App\Models\WeightClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DivisionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * php artisan db:seed --class=DivisionsSeeder
     */
    public function run(): void
    {
        $weightClasses = WeightClass::all();
        $beltGroups = BeltGroup::all();
        $genders = ['male', 'female'];

        foreach ($weightClasses as $class) {
            foreach ($beltGroups as $group) {
                foreach ($genders as $gender) {
                    Division::firstOrCreate([
                        'weight_class_id' => $class->id,
                        'belt_group_id' => $group->id,
                        'gender' => $gender,
                    ]);
                }
            }
        }
    }
}
