<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;

    protected $fillable = [
        'weight_class_id',
        'belt_group_id',
        'gender',
    ];

    public function weightClass()
    {
        return $this->belongsTo(WeightClass::class);
    }

    public function beltGroup()
    {
        return $this->belongsTo(BeltGroup::class);
    }

    public function competitors()
    {
        return $this->hasMany(TournamentRegistration::class);
    }

    public function getNameAttribute()
    {
        return ucfirst($this->gender) . ' - ' .
            ($this->weightClass->className->name ?? '') . ' - ' .
            ($this->beltGroup->name ?? '');
    }
}
