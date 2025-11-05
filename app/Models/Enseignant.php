<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'post_nom',
        'prenom',
        'email',
        'telephone',
        'matiere',
        'specialite',
        'salaire',
        'school_id',
    ];
    // Relation avec les cours
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    // Relation avec les classes (professeur principal)
    public function classesPrincipales()
    {
        return $this->hasMany(Classe::class, 'prof_principal_id');
    }

    // Relation avec les autorisations demandées
    public function autorisations()
    {
        return $this->hasMany(Autorisation::class, 'demandeur_id');
    }
}
