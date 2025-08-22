<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'medicament_id',
        'quantite',
        'posologie',
        'duree_traitement'
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

}
