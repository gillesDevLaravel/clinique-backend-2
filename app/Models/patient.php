<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date_naissance',
        'sexe',
        'groupe_sanguin',
        'antecedents',
    ];

    // 🔗 Relation : un patient appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
