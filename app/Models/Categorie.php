<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\Film;


class Categorie extends Model
{
    protected $fillable = ['nom_categorie'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }

}
