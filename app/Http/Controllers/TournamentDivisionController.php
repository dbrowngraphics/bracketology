<?php

namespace App\Http\Controllers;

use App\Models\Belt;
use App\Models\Division;
use App\Models\BeltGroup;
use App\Models\WeightClass;
use Illuminate\Http\Request;
use App\Models\TournamentRegistration;

class TournamentDivisionController extends Controller
{
    public function index()
    {
        $weightClasses = WeightClass::with('className')->get();

        // Build nested division data
        $data = $weightClasses
            ->groupBy('division') // e.g., 'adult' or 'kid'
            ->map(function ($divisionClasses, $divisionName) {
                $genders = $divisionClasses->groupBy('gender')->map(function ($genderClasses, $gender) {
                    $classes = $genderClasses->map(function ($weightClass) {
                        // Get competitors within this weight class
                        $competitors = TournamentRegistration::query()
                            ->where('gender', $weightClass->gender)
                            ->whereBetween('weight', [
                                $weightClass->min_weight ?? 0,
                                $weightClass->max_weight ?? 999
                            ])
                            ->when(
                                $weightClass->division === 'adult',
                                fn($q) => $q->where('age', '>=', 18),
                                fn($q) => $q->where('age', '<', 18)
                            )
                            ->with(['belt.groups'])
                            ->get();

                        // Group competitors by their belt group
                        $beltGroups = $competitors
                            ->groupBy(fn($p) => optional($p->belt->beltGroup)->name ?? 'Unassigned')
                            ->map(fn($group, $groupName) => [
                                'group_name' => $groupName,
                                'competitors' => $group->values(),
                            ])
                            ->values();

                        return [
                            'weight_class_name' => $weightClass->className->name ?? 'Unknown Class',
                            'weight_range' => [
                                'min' => $weightClass->min_weight,
                                'max' => $weightClass->max_weight,
                            ],
                            'belt_groups' => $beltGroups,
                        ];
                    });

                    return [
                        'gender' => $gender,
                        'weight_classes' => $classes->values(),
                    ];
                });

                return [
                    'division' => $divisionName,
                    'genders' => $genders->values(),
                ];
            });

        return view('tournament.divisions', compact('data'));
    }

    public function divisions()
    {
        $person = TournamentRegistration::query()->with('belt.beltGroup')->first();
        // $belt = Belt::query()->first();
        // $beltGroup = BeltGroup::with('belts')->get();

        $beltGroupId = optional($person->belt->beltGroup->first())->id;

        // dd($person, $person->belt, $person->belt->beltGroup, $beltGroupId);

        // if (!$beltGroupId) {
        //     return null; // belt or belt group missing
        // }

        // Find weight class by gender + age
        $weightClass = WeightClass::query()
            ->where('gender', $person->gender)
            ->where(function ($query) use ($person) {
                if ($person->age >= 18) {
                    $query->where('division', 'adult');
                } else {
                    $query->where('division', 'kid');
                }
            })
            // ->where('min_weight', '<=', $this->weight)
            ->where('max_weight', '>=', $person->weight)
            // ->order_by('max_weigtht')
            ->first();

        // dd($beltGroupId, $weightClass);

        if (!$weightClass) {
            return null;
        }

        // Find or create division
        $division = Division::firstOrCreate([
            'weight_class_id' => $weightClass->id,
            'belt_group_id'   => $beltGroupId,
            'gender'          => $person->gender,
        ]);

        // Assign it
        $person->division()->associate($division);
        $person->save();

        dD('Person saved!');
    }
}
