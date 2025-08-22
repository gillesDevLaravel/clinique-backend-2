<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'rendez_vous_id',
        'medecin_id',
        'patient_id',
        'diagnostic',
        'observations',
        'date_consultation'
    ];

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    // Relation avec prescriptions
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

}
