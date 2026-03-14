<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Superhero extends Model
{
    protected $fillable = [
        'nombre_real', 
        'nombre_superheroe', 
        'foto_url', 
        'informacion_adicional'
    ];
}