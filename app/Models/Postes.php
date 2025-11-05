<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postes extends Model
{
    protected $fillable = [
        'name',
        'numero_poste',
        'school_id'
    ];
}
