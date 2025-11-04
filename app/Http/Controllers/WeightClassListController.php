<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TournamentRegistration;
use App\Models\WeightClass;

class WeightClassListController extends Controller
{
    public function index()
    {
        // Load all weight classes with class name
        $weightClasses = WeightClass::with('className')->get();

        $data = $weightClasses
            ->groupBy('division') // Step 1: group all weight classes by division (adult/kid)
            ->map(function ($divisionClasses, $divisionName) {

                // Group again by gender inside each division (male/female)
                $genders = $divisionClasses->groupBy('gender')->map(function ($genderClasses, $gender) {

                    // Map through each weight class (e.g., Feather, Light, Heavy)
                    $classes = $genderClasses->map(function ($weightClass) {

                        // Base query: all people matching this division/gender/weight range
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

                        // Group those competitors by their belt group (Beginner, Intermediate, etc.)
                        $beltGroups = $competitors
                            ->groupBy(fn($p) => optional($p->belt->groups)->name ?? 'Unassigned')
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

        return view('weight_classes_list.index', compact('data'));
    }
}
