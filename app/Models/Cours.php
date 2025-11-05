<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'enseignant_id',
        'classe_id',
        'horaire',
        'salle'
    ];

    // Relation avec l'enseignant
    public function enseignant()
    {
        return $this->belongsTo(Staffs::class);
    }

    // Relation avec la classe
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    // Relation avec les notes
    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
