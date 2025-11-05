<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'eleve_id',
        'cours_id',
        'note',
        'valide'
    ];

    // Relation avec l'élève
    public function eleve()
    {
        return $this->belongsTo(Eleves::class);
    }

    // Relation avec le cours
    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
}
