<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autorisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'cible',
        'demandeur_id',
        'approuve'
    ];

    // Relation avec l’enseignant demandeur
    public function demandeur()
    {
        return $this->belongsTo(Enseignant::class, 'demandeur_id');
    }
}
