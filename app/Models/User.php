<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'role_id',
        'telephone',
        'adresse',
        'date_naissance',
        'sexe'
    ];
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    // Relation avec Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }


    // Relation : un utilisateur peut avoir plusieurs antécédents
   public function antecedents()
    {
    return $this->hasMany(Antecedent::class);
    }

    // Exemple : relation avec rendez-vous (en tant que patient)
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'patient_id');
    }

    // Relation : un utilisateur peut avoir plusieurs rendez-vous en tant que médecin
    public function rendezVousMedecins()
    {
    return $this->hasMany(RendezVous::class, 'medecin_id');
    }

    public function patient()
{
    return $this->hasOne(Patient::class);
}

    
}
