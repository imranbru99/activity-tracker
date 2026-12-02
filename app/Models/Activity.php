<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table = 'activities';

    protected $fillable = ['activity', 'minutes', 'place', 'hard'];

    protected $casts = [];
}
