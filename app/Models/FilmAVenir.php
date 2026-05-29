<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilmAVenir extends Model
{
    protected $fillable = ['titre', 'date_sortie', 'affiche'];
}
