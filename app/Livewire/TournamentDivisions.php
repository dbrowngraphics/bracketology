<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\WeightClass;
use App\Models\TournamentRegistration;

class TournamentDivisions extends Component
{
    public $division = 'adult';
    public $gender = 'male';
    public $beltGroup = 'All';

    public $divisions = ['adult', 'kid'];
    public $genders = ['male', 'female'];
    public $beltGroups = [];

    public function mount()
    {
        // Collect all belt group names dynamically from existing records
        $this->beltGroups = \App\Models\BeltGroup::pluck('name')->prepend('All')->toArray();
    }

    public function render()
    {
        $weightClasses = WeightClass::with('className')
            ->where('division', $this->division)
            ->where('gender', $this->gender)
            ->get();

        $data = $weightClasses->map(function ($weightClass) {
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
                ->with(['belt.group'])
                ->get();

            // Filter by belt group (if not "All")
            if ($this->beltGroup !== 'All') {
                $competitors = $competitors->filter(
                    fn($p) =>
                    optional($p->belt->beltGroup)->name === $this->beltGroup
                );
            }

            // Group by belt group name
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

        return view('livewire.tournament-divisions', [
            'data' => $data
        ])->layout('layouts.app');
    }
}
