<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'projection_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'tarif',
        'moyen_paiement'
    ];

    public function projection()
    {
        return $this->belongsTo(Projection::class);
    }
}
