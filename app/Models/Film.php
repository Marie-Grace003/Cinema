<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Categorie;


class Film extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'description', 'affiche', 'categorie_id', 'duree', 'acteurs', 'bande_annonce'];

    public function projections()
    {
        return $this->hasMany(Projection::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

}
