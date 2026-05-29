<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Projection extends Model
{
    use HasFactory;

    protected $fillable = ['film_id', 'salle_id', 'date_projection', 'heure_projection'];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}
