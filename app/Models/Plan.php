<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plans extends Model
{
    
    protected $fillable = [
        'plan',
        'staff_student_limit',
        'cloud',
        'price'
    ];
}
