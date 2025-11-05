<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'niveau',
        'prof_principal_id',
        'effectif_max'
    ];

    // Relation avec le professeur principal
    public function profPrincipal()
    {
        return $this->belongsTo(Enseignant::class, 'prof_principal_id');
    }

    // Relation avec les élèves
    public function eleves()
    {
        return $this->hasMany(Eleves::class);
    }

    // Relation avec les cours
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
