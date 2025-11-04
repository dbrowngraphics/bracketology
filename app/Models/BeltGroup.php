<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Belt;

class BeltGroup extends Model
{
    protected $fillable = ['name', 'description'];

    protected $table = 'belt_groups';

    public function belts()
    {
        return $this->belongsToMany(Belt::class, 'belt_group_belts');
    }
}
