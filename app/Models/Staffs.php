<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staffs extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'post_nom',
        'prenom',
        'poste',
        'salaire',
        'etat_civil',
        'origine',
        'specialite',
        'cours',
        'adresse',
        'email',
        'telephone',
        'school_id',
        'cours',
        'employee_key',
    ];
}
