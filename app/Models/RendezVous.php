<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_heure',
        'status',
        'motif'
    ];

    // Relation vers patient : un rendez-vous appartient à un patient
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    // Relation vers médecin : un rendez-vous appartient à un médecin
    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    // Relation : un rendez-vous peut avoir une consultation
    public function consultation()
    {
        return $this->hasOne(Consultation::class);
    }
}
