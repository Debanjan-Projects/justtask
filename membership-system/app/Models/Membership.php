<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    // Mass assignable fields
    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'description',
    ];
}
