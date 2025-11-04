<?php

namespace Database\Seeders;

use App\Models\Belt;
use App\Models\BeltGroup;
use App\Models\MartialArtsBelt;
use Illuminate\Database\Seeder;

class BeltGroupsSeeder extends Seeder
{
    public function run()
    {
        $beginner = BeltGroup::create([
            'name' => 'Beginner',
            'description' => 'White, Yellow, and Green belts',
        ]);

        $advanced = BeltGroup::create([
            'name' => 'Advanced',
            'description' => 'Red and Brown belts',
        ]);

        // Attach belts
        $beginner->belts()->attach(
            Belt::whereIn('name', ['White', 'Yellow', 'Green'])->pluck('id')
        );

        $advanced->belts()->attach(
            Belt::whereIn('name', ['Red', 'Brown'])->pluck('id')
        );
    }
}
