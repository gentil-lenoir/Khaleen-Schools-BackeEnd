<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleves extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'post_nom',
        'prenom',
        'email',
        'telephone',
        'parent_nom',
        'parent_email',
        'parent_telephone',
        'origine',
        'etat',
        'classe_id',
        'date_naissance',
        'school_id',
        'sexe',
        'student_roll_number'
    ];

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
}
