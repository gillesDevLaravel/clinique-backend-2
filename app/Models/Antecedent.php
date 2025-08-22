<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antecedent extends Model
{
    use HasFactory;

     protected $fillable = [
        'user_id',
        'maladie',
        'traitement',
        'date_diagnostic',
        'remarques'
    ];

    // Relation vers User: un antécédent appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
