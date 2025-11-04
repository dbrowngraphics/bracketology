<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class TournamentRegistration extends Model
{
    protected $fillable = [
        'name',
        'age',
        'gender',
        'weight',
        'height',
        'belt_id',
        'school_name',
        'division_id',
    ];

    // protected static function booted()
    // {
    //     static::saving(function ($registration) {
    //         $registration->assignDivision();
    //     });
    // }

    public function belt()
    {
        return $this->belongsTo(Belt::class, 'belt_id');
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * Automatically assign a division based on gender, weight, and belt.
     */
    public function assignDivision(): ?Division
    {
        $beltGroupId = optional($this->belt->beltGroup->id);

        if (!$beltGroupId) {
            return null; // belt or belt group missing
        }

        // Find weight class by gender + age
        $weightClass = WeightClass::query()
            ->where('gender', $this->gender)
            ->where(function ($query) {
                if ($this->age >= 18) {
                    $query->where('division', 'adult');
                } else {
                    $query->where('division', 'kid');
                }
            })
            // ->where('min_weight', '<=', $this->weight)
            ->where('max_weight', '>=', $this->weight)
            ->order_by('max_weigtht')
            ->first();

        if (!$weightClass) {
            return null;
        }

        // Find or create division
        $division = Division::firstOrCreate([
            'weight_class_id' => $weightClass->id,
            'belt_group_id'   => $beltGroupId,
            'gender'          => $this->gender,
        ]);

        // Assign it
        $this->division()->associate($division);
        $this->save();

        return $division;
    }
}
